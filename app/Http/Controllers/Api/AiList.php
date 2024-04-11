<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use App\Models\Tags;
use Illuminate\Http\Request;

class AiList extends Controller
{
    public function my(Request $request)
    {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        $prompts = $request->user()->prompts()->paginate($limit, ['*'], 'page', $page);
        return response()->json($prompts);
    }

    public function favorite(Request $request)
    {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        $prompts = $request->user()->favorites()->paginate($limit, ['*'], 'page', $page);
        return response()->json($prompts);
    }

    public function explore(Request $request)
    {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        $prompts = Prompt::includeFeatured()->paginate($limit, ['*'], 'page', $page);
        return response()->json($prompts);
    }

    public function tag(Request $request)
    {
        $tag = $request->input('tag', '');
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        if (Tags::which($tag)->count() === 0) {
            return response()->json([
                'message' => __('Tag not found')
            ], 404);
        }

        $prompts = Tags::which($tag)->firstOrFail()->prompts()->includeFeatured()->paginate($limit, ['*'], 'page', $page);
        return response()->json($prompts);
    }

    public function saved_tags(Request $request)
    {
        $tags = $request->user()->tags()->get();
        return response()->json($tags);
    }
}
