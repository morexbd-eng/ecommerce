<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getCategories()
    {
        $categories = Category::with(['subcategories' => function($q){
            $q->where('status', 1);
        }])->where('status', 1)->get();

        return response()->json([
            'categories' => $categories
        ]);
    }

    public function getCategoryOne(){
        $category = Category::active()->orderBy('id')->skip(0)->first();
        
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $products = Product::where('category_id', $category->id)
            ->active()
            ->take(4)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->price,
                    'old_price' => $product->cost_price,
                    'image' => $product->image,
                    'image_url' => $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : null),
                    'is_sale' => $product->is_featured,
                ];
            });

        return response()->json([
            'success' => true,
            'category' => $category,
            'products' => $products,
        ], 200);
    }

    public function getCategoryTwo(){
        $category = Category::active()->orderBy('id')->skip(1)->first();
        
        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found'
            ], 404);
        }

        $products = Product::where('category_id', $category->id)
            ->active()
            ->take(4)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->price,
                    'old_price' => $product->cost_price,
                    'image' => $product->image,
                    'image_url' => $product->image_url ?: ($product->image ? asset('storage/' . $product->image) : null),
                    'is_sale' => $product->is_featured,
                ];
            });

        return response()->json([
            'success' => true,
            'category' => $category,
            'products' => $products,
        ], 200);
    }




    public function getCategoryThree(){
        $category = Category::whereStatus(1)->first();
        $categories = Product::with(['category' => function($q){
            $q->where('status', 1);
        }])->where('category_id', $category->id)->where('status', 1)->get();

        return response()->json([
            'count' => $categories->count(),
            'categories' => $categories,
        ]);
    }

    public function getCategoryFour(){
        $category = Category::whereStatus(1)->first();
        $categories = Product::with(['category' => function($q){
            $q->where('status', 1);
        }])->where('category_id', $category->id)->where('status', 1)->get();

        return response()->json([
            'count' => $categories->count(),
            'categories' => $categories,
        ]);
    }

    public function getCategoryFive(){
        $category = Category::whereStatus(1)->first();
        $categories = Product::with(['category' => function($q){
            $q->where('status', 1);
        }])->where('category_id', $category->id)->where('status', 1)->get();

        return response()->json([
            'count' => $categories->count(),
            'categories' => $categories,
        ]);
    }
}
