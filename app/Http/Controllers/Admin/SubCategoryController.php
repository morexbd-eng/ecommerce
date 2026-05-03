<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubCategoryController extends Controller
{
    public function index(){
        $subcategories = SubCategory::all();
        return view('admin.subcategories.index', compact('subcategories'));
    }
    public function create(){
        $categories = Category::all();
        return view('admin.subcategories.create', compact('categories'));
    }
    public function edit($id){
        $subcategory = SubCategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.subcategories.edit', compact('subcategory', 'categories'));
    }

    public function store(Request $request)
    {
        // validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:1,0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // image upload
        $image = null;
        if ($request->hasFile('image')) {
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $request->file('image')->storeAs('subcategories', $nameGen, 'public');
        }
        $slug = generateSlug(SubCategory::class, $request->name);
        // create
        SubCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'image' => $image,
            'status' => $request->status,
            'category_id' => $request->category_id,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords
        ]);

        // return JSON response (AJAX)
        return response()->json([
            'status' => 'success',
            'message' => 'SubCategory created successfully'
        ]);
    }

    public function update(Request $request, $id)
    {
        // validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:1,0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $subcategory = SubCategory::findOrFail($id);
        // slug (only if name changed)
        $slug = $subcategory->name !== $request->name
            ? generateSlug(SubCategory::class, $request->name, 'slug', $subcategory->id)
            : $subcategory->slug;
        // image update
        $image = $subcategory->image;
        if ($request->hasFile('image')) {
            // old image delete
            if ($image && Storage::disk('public')->exists($image)) {
                Storage::disk('public')->delete($image);
            }
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $request->file('image')->storeAs('subcategories', $nameGen, 'public');
        } else {
            $image = $request->input('old_image');
        }

        // update
        $subcategory->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'image' => $image,
            'status' => $request->status,
            'category_id' => $request->category_id,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
        ]);

        // JSON response (AJAX)
        return response()->json([
            'status' => 'success',
            'message' => 'SubCategory updated successfully'
        ]);
    }
}
