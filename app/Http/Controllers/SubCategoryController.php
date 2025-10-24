<?php

namespace App\Http\Controllers;

use App\Models\Observation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SubCategory;

class SubCategoryController extends Controller
{
    public function storeSubCategory(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:sub_categories',
            'category_id'=>'required|numeric|exists:categories,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ]);
        }
        $sub_category = SubCategory::create([
            'name'=>$request->name,
            'category_id'=>$request->category_id
        ]);
        return response()->json([
            'status'=>'success',
            'message'=>'SubCategory added successfully',
            'sub_category'=>$sub_category,
        ]);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'sub_category_id'=>'required|exists:sub_categories,id',
            'category_id'=>'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:sub_categories,name,'. $request->sub_category_id,
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>'validation error',
                'errors'=>$validator->messages(),
            ],422);
        }
        SubCategory::find($request->sub_category_id)->update([
            'name'=>$request->name,
            'category_id'=>$request->category_id
        ]);
        return response()->json([
            'status'=>'success',
            'message'=>'SubCategory updated successfully',
            'sub_category'=>SubCategory::find($request->sub_category_id),
        ],200);
    }

    public function destroy($id) {
        $sub_category = SubCategory::where('id', $id)->first();
        if (!$sub_category) {
            return response()->json([
                'status'=>'failed',
                'message'=>'No Sub Category found'
            ], 404);
        }
        $observation = Observation::where('sub_category_id', $id)->first();
        if ($observation) {
            return response()->json([
                'status'=>'failed',
                'message'=>'This sub-category has at least one observation'
            ],403);
        }
        $sub_category->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'sub-category deleted successfully'
        ],200);
    }
}
