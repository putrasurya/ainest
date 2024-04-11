<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use App\Models\PromptResult;
use App\Models\Tags;
use App\Models\PromptDiscussion;
use App\Enums\AiTypeEnum;
use App\Enums\WebConfigEnum;
use App\Enums\ImageSizeEnum;
use App\Helpers\WebConfig;
use App\Actions\Ai\GenerateOpenAiImage;
use App\Actions\Ai\GenerateOpenAiText;
use App\Models\Gallery;
use App\Models\Workbook;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;

class Ai extends Controller
{

    private function can_use_image(Prompt $prompt)
    {
        return $prompt->can_use_image 
            && str_contains(strtolower(WebConfig::String(WebConfigEnum::OpenAiModelText)), 'vision')
            && $prompt->ai_type === AiTypeEnum::Text;
    }

    public function use(Request $request)
    {
        try {
            $prompt = Prompt::findOrFail($request->input('prompt_id'));

            if (AiTypeEnum::Chat == $prompt->ai_type) {
                return response()->json([
                    'message' => __('Chat is not supported')
                ], 422);
            }

            if ($prompt->user_id !== $request->user()->id && $prompt->is_private === true) {
                return response()->json([
                    'message' => __('This AI is private')
                ], 404);
            }

            $user_input = [];
            $image_upload = $request->file('image_upload');
            $image_size = ImageSizeEnum::s256x256->value;
            $image_path = null;
            $user_input_log = [];

            if (AiTypeEnum::Image == $prompt->ai_type) {
                if (null == $request->input('image_size') || !in_array($request->input('image_size'), ['256x256', '512x512', '1024x1024'])) {
                    return response()->json([
                        'message' => __('Invalid image size, must be 256x256, 512x512, or 1024x1024')
                    ], 422);
                } else {
                    $image_size = $request->input('image_size');
                    unset($user_input['image_size']);
                }
            } 

            if (!Gate::allows('use-prompt', [$prompt, $image_size])) {
                return response()->json([
                    'message' => __('Insufficient remaining token')
                ], 422);
            }

            foreach ($prompt->input_name as $input_name) {
                $user_input[$input_name] = '';
                $user_input_log[$input_name] = '';
            }

            if (AiTypeEnum::Text == $prompt->ai_type && $this->can_use_image($prompt) && !$image_upload) {
                return response()->json([
                    'message' => __('field image_upload is required')
                ], 422);
            }

            foreach ($request->input() as $key => $value) {
                if ($key === 'prompt_id') continue;
                $user_input[$key] = $value;
                $user_input_log[$key] = $value;
            }

            if ($this->can_use_image($prompt) && $image_upload) {
                // validate if the image is valid 
                $request->validate([
                    'image_upload' => 'required|image|max:5120'
                ]);

                $image_path = $image_upload->storePublicly('public/images/user/'.$request->user()->id);
                $image_path = str_replace('public', 'storage', $image_path);
                $user_input_log['__image_upload__'] = $image_path;
            }

            $validator = validator()->make(
                $this->can_use_image($prompt) ? array_merge($user_input, ['image_upload' => $image_upload]) : $user_input,
                ['*' => 'required']
            );

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $response = null;

            if (AiTypeEnum::Text === $prompt->ai_type) {
                $response = app(GenerateOpenAiText::class)($prompt, $user_input, $image_path);
            }

            if (AiTypeEnum::Image === $prompt->ai_type) {
                $response = app(GenerateOpenAiImage::class)($prompt, $user_input, $request->user(), ImageSizeEnum::from($image_size));
            }

            $result = new PromptResult;
            $result->gpt_model = $response->model;
            $result->result = htmlspecialchars($response->result);
            $result->image_dimension = $response->generatedImageSize;
            $result->messages = $response->messages;
            $result->total_words = str()->wordCount($response->result);
            $result->total_tokens = $response->totalTokens;
            $result->tokens_prompt = $response->promptTokens;
            $result->tokens_completion = $response->completionTokens;
            $result->completion_finish_reason = $response->lastFinishReason;
            $result->user_input_log = $user_input_log;
            $result->user_id = auth()->id();
            $result->prompt_id = $prompt->id;
            $result->conversation_is_open = $prompt->ai_type === AiTypeEnum::Chat;
            $result->save();

            // if $user_input_log contain key '__image_upload__', then modify $result and wrap the value of it with "url" 
            if (array_key_exists('__image_upload__', $user_input_log)) {
                $user_input_log['__image_upload__'] = url($user_input_log['__image_upload__']);
                $result->user_input_log = $user_input_log;
            }

            return response()->json($result);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('AI not found')
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function history(Request $request)
    {
        try {
            $prompt_id = $request->input('prompt_id');
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);

            $results = PromptResult::where([
                'prompt_id' => $prompt_id,
                'user_id' => $request->user()->id,
                'conversation_is_open' => false
            ])->paginate($limit, ['*'], 'page', $page);

            return response()->json($results);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('AI not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function result(Request $request)
    {
        try {
            $result_id = $request->input('result_id');
            $result = PromptResult::findOrFail($result_id);

            return response()->json($result);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Result not found')
            ], 404);
        } catch (\Exception $e) {
            dd($e);
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function result_flag_set(Request $request)
    {
        try {
            $result_id = $request->input('result_id');
            $result = PromptResult::findOrFail($result_id);

            $result->marked = true;
            $result->save();

            return response()->json($result);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Result not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function result_flag_unset(Request $request)
    {
        try {
            $result_id = $request->input('result_id');
            $result = PromptResult::findOrFail($result_id);

            $result->marked = false;
            $result->save();

            return response()->json($result);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Result not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function result_save_to_workbook(Request $request)
    {
        try {
            $result_id = $request->input('result_id');
            $result = PromptResult::findOrFail($result_id);
            $title = $request->input('title');

            $request->validate([
                'title' => 'required|string|max:100',
            ]);

            $workbook = new Workbook;
            $workbook->title = $title;
            $workbook->content = $result->result_br;
            $workbook->user_id = auth()->id();
            $workbook->prompt_id = $result->prompt_id;

            $workbook->save();

            return response()->json($workbook);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Result not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function result_save_to_gallery(Request $request)
    {
        try {
            $result_id = $request->input('result_id');
            $result = PromptResult::findOrFail($result_id);
            $name = $request->input('name');

            $request->validate([
                'name' => 'required|string|max:200',
            ]);

            $gallery = new Gallery();
            $gallery->name = $name;
            $gallery->url = $result->result;
            $gallery->size = $result->image_dimension;
            $gallery->user_id = $request->user()->id;
            $gallery->prompt_id = $result->prompt_id;

            $gallery->save();

            return response()->json($gallery);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Result not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function discussion(Request $request)
    {
        try {
            $prompt = Prompt::findOrFail($request->input('prompt_id'));
            $parent_id = $request->input('parent_id', null);
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            $sort_date = $request->input('sort_date', 'asc');
            $discussion = PromptDiscussion::where('prompt_id', $prompt->id)
                ->where('parent_id', $parent_id)
                ->orderBy('created_at', $sort_date)
                ->paginate($limit, ['*'], 'page', $page);

            foreach ($discussion as $item) {
                $item->append('total_replies');
                $item->append('total_likes');
            }

            return response()->json($discussion);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('AI not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function discussion_like_set(Request $request)
    {
        try {
            $discussion_id = $request->input('discussion_id');
            $discussion = PromptDiscussion::findOrFail($discussion_id);

            $discussion->likes()->syncWithoutDetaching([
                $request->user()->id => [
                    'prompt_id' => $discussion->prompt_id
                ]
            ]);

            $discussion->append('total_likes');
            $discussion->append('total_replies');

            return response()->json($discussion);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Discussion not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function discussion_like_unset(Request $request)
    {
        try {
            $discussion_id = $request->input('discussion_id');
            $discussion = PromptDiscussion::findOrFail($discussion_id);

            $discussion->likes()->detach([$request->user()->id]);

            $discussion->append('total_likes');
            $discussion->append('total_replies');

            return response()->json($discussion);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Discussion not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function discussion_reply(Request $request)
    {
        try {
            $prompt = Prompt::findOrFail($request->input('prompt_id'));
            $parent_id = $request->input('parent_id');
            $comment = $request->input('comment');

            $request->validate([
                'comment' => 'required|string|max:2000',
            ]);

            $discussion = new PromptDiscussion;
            $discussion->prompt_id = $prompt->id;
            $discussion->parent_id = $parent_id;
            $discussion->comment = $comment;
            $discussion->user_id = $request->user()->id;

            $discussion->save();

            $discussion->append('total_likes');
            $discussion->append('total_replies');

            return response()->json($discussion);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('AI not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}