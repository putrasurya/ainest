<?php

namespace App\Models;

use App\Models\Traits\HasDateFormat;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use OpenAI\Responses\Completions;

class PromptResult extends Model
{
    use SoftDeletes, HasUlids, HasDateFormat;

    protected $fillable = [
        'gpt_model',
        'result',
        'total_words',
        'total_tokens',
        'tokens_prompt',
        'tokens_completion',
        'completion_finish_reason',
        'user_input_log',
        'user_id',
        'prompt_id'
    ];

    protected $casts = [
        'user_input_log' => 'array'
    ];

    public function getResultBrAttribute()
    {
        return nl2br($this->result);
    }

//    public function setDataFromResponse(Completions\CreateResponse $response, User $user, Prompt $prompt): self
//    {
//        $this->model = $response->model;
//        $this->result = '';
//        $this->total_words = 0;
//        $this->total_tokens = $response->usage->totalTokens;
//        $this->tokens_prompt = $response->usage->promptTokens;
//        $this->tokens_completion = $response->usage->completionTokens;
//        $this->user_id = $user->id;
//        $this->prompt_id = $prompt->id;
//
//        foreach ($response->choices as $result) {
//            $this->result .= $result->text;
//            $this->total_words += Str::wordCount($result->text);
//        }
//
//        return $this;
//    }
}
