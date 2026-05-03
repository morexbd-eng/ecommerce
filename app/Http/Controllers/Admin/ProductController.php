<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'subcategory', 'brand')->get();
        return view('admin.products.index', compact('products'));
    }
    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::pluck('name','id'),
            'subcategories' => SubCategory::pluck('name','id'),
            'brands' => Brand::pluck('name','id'),
        ]);
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::pluck('name','id'),
            'subcategories' => SubCategory::pluck('name','id'),
            'brands' => Brand::pluck('name','id'),
        ]);
    }

    public function store(Request $request)
    {   // Store a new product in the database
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:1,0',
            'is_featured' => 'required|in:1,0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        // FIX USER ID
        $validatedData['user_id'] = Auth::id() ?? 1;

        // SKU
        $validatedData['sku'] = IdGenerator::generate(['table' => 'products', 'field' => 'sku', 'length' => 10, 'prefix' => 'SKU-']);

        // SLUG
        $validatedData['slug'] = generateSlug(Product::class, $request->name);

        // IMAGE
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $validatedData['image'] = $file->storeAs('products', $name, 'public');
        }

        Product::create($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Product created successfully'
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'price' => 'required|numeric',
            'cost_price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:1,0',
            'is_featured' => 'required|in:1,0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        // Slug Update
        $slug = $product->name !== $request->name
            ? generateSlug(Product::class, $request->name, 'slug', $product->id)
            : $product->slug;
        $validatedData['slug'] = $slug;

        // IMAGE
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time() . '.' . $file->getClientOriginalExtension();
            $validatedData['image'] = $file->storeAs('products', $name, 'public');
        } else {
            $validatedData['image'] = $request->input('old_image', $product->image);
        }

        $product->update($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully'
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json([
            'message' => 'Product deleted successfully',
            'status' => 'success'
        ], 200);
    }
}
