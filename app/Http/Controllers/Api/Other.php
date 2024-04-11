<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Prompt;
use App\Models\Tags;
use App\Models\UserToken;
use Illuminate\Http\Request;

class Other extends Controller
{
    public function gallery(Request $request)
    {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        return response()->json(Gallery::where('user_id', $request->user()->id)->paginate($limit, ['*'], 'page', $page));
    }

    public function token(Request $request)
    {
        return response()->json($request->user()->token);
    }
}