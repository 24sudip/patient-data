<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\{Category, SubCategory};

class CategoryController extends Controller
{
    public function storeCategory(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
        ]);
        if ($validator->fails()) {
            return response()->json(data: [
                'status'=>'failed',
                'message'=>$validator->messages()->first()
            ], status: 500);
        }
        $category = Category::create([
            'name'=>$request->name
        ]);
        return response()->json(data: [
            'status'=>'success',
            'message'=>'Category added successfully',
            'category'=>$category,
        ], status: 201);
    }

    public function relatedSubCategory($id) {
        $sub_categories = SubCategory::where('category_id', $id)->get();
        if ($sub_categories->isNotEmpty()) {
            return response()->json(data: [
                'status'=>'success',
                'message'=>'SubCategory found successfully',
                'sub_categories'=>$sub_categories,
            ], status: 201);
        } else {
            return response()->json(data: [
                'status'=>'failed',
                'message'=>'No SubCategory belongs to this category'
            ], status: 500);
        }
    }

    public function allCategory() {
        $categories = Category::all();
        return response()->json(data: [
            'status'=>'success',
            'message'=>'All categories retrieved successfully',
            'categories'=>$categories,
        ], status: 201);
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'category_id'=>'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:categories,name,'. $request->category_id,
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'=>'failed',
                'message'=>'Validation error',
                'errors'=>$validator->messages(),
            ], 422);
        }
        Category::find($request->category_id)->update([
            'name'=>$request->name
        ]);
        return response()->json([
            'status'=>'success',
            'message'=>'Category updated successfully',
            'category'=>Category::find($request->category_id),
        ], 200);
    }

    public function destroy($id) {
        $category = Category::where('id', $id)->first();
        if (!$category) {
            return response()->json([
                'status'=>'failed',
                'message'=>'No Category found',
            ], 404);
        }
        $sub_category = SubCategory::where('category_id', $id)->first();
        if ($sub_category) {
            return response()->json([
                'status'=>'failed',
                'message'=>'One Sub Category found',
            ], 403);
        }
        $category->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Category deleted successfully',
        ], 200);
    }
}
