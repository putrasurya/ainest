<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Prompt;
use App\Models\Tags;
use App\Models\Workbook as ModelsWorkbook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class Workbook extends Controller
{
    public function workbook(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);

            $workbooks = ModelsWorkbook::where(['user_id'=>$request->user()->id])->paginate($limit, ['*'], 'page', $page);
            return response()->json($workbooks);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function workbook_update(Request $request)
    {
        try {
            $workbook = ModelsWorkbook::findorFail($request->input('workbook_id'));

            if ($workbook->user_id !== $request->user()->id) {
                return response()->json(['message' => __('You do not own this workbook')], 422);
            }

            $workbook->title = $request->input('title');
            $workbook->content = $request->input('content');
            $workbook->save();
            return response()->json($workbook);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Workbook not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function workbook_delete(Request $request)
    {
        try {
            $workbook = ModelsWorkbook::findorFail($request->input('workbook_id'));

            if ($workbook->user_id !== $request->user()->id) {
                return response()->json(['message' => __('You do not own this workbook')], 422);
            }

            $workbook->delete();
            return response()->json([
                'message' => __('Workbook deleted')
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Workbook not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function workbook_bookmark_set(Request $request)
    {
        try {
            $workbook = ModelsWorkbook::findorFail($request->input('workbook_id'));

            if ($workbook->user_id !== $request->user()->id) {
                return response()->json(['message' => __('You do not own this workbook')], 422);
            }

            $workbook->bookmarked = true;
            $workbook->save();
            return response()->json($workbook);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Workbook not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function workbook_bookmark_unset(Request $request)
    {
        try {
            $workbook = ModelsWorkbook::findorFail($request->input('workbook_id'));

            if ($workbook->user_id !== $request->user()->id) {
                return response()->json(['message' => __('You do not own this workbook')], 422);
            }

            $workbook->bookmarked = false;
            $workbook->save();
            return response()->json($workbook);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => __('Workbook not found')
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}