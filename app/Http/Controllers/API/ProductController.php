<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SubCategory;

class ProductController extends Controller
{
    public function getSubcategories($category_id)
    {
        return SubCategory::where('category_id', $category_id)->pluck('name', 'id');
    }

    public function getFeatured()
    {
        $products = Product::with(['category', 'subcategory', 'brand'])
            ->featured()
            ->active()
            ->latest()
            ->take(12) // limit for homepage
            ->get();

        return response()->json([
            'success' => true,
            'count' => $products->count(),
            'products' => $products
        ]);
    }

    public function getProducts()
    {
        $products = Product::with(['category', 'subcategory', 'brand'])
            ->active()
            ->notFeatured()
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'count' => $products->count(),
            'products' => $products
        ]);
    }
}
