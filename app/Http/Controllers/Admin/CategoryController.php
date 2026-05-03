<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::with('parents', 'products')->get();
        return view('admin.categories.index', compact('categories'));
    }
    public function create(){
        return view('admin.categories.create');
    }
    public function edit($id){
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }
    
    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {   // validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // slug
        $slug = generateSlug(Category::class, $request->name);

        // image upload
        $image = null;
        if ($request->hasFile('image')) {
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $request->file('image')->storeAs('categories', $nameGen, 'public');
        }

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'status' => $request->status,
            'image' => $image,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully'
        ]);
    }

    /**
    * Update the specified category in storage.
    */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_keywords' => 'nullable|string',
        ]);

        // Image Upload or Keep Old
        if ($request->hasFile('image')) {
            // Old image delete (optional)
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $imagePath = $request->file('image')->storeAs('categories', $nameGen, 'public');
        } else {
            $imagePath = $request->input('old_image');
        }
        // Slug Update
        $slug = $category->name !== $request->name
            ? generateSlug(Category::class, $request->name, 'slug', $category->id)
            : $category->slug;

        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'status' => $request->status,
            'image' => $imagePath,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Category Updated Successfully'
        ], 200);
    }

    
}
