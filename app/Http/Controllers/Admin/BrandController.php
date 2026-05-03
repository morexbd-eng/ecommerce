<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    // pages
    public function index(){
        $brands = Brand::all();
        return view('admin.brands.index', compact('brands'));
    }
    public function create(){
        return view('admin.brands.create');
    }
    public function edit($id){
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    // actions
    public function store(Request $request){
        // validation
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required:in:1,0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // slug
        $slug = generateSlug(Brand::class, $request->name);

        // image upload
        $image = null;
        if ($request->hasFile('image')) {
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $request->file('image')->storeAs('brands', $nameGen, 'public');
        }

        Brand::create([
            'name' => $request->name,
            'slug' => $slug,
            'status' => $request->status,
            'image' => $image,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:1,0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $brand = Brand::findOrFail($id);

        $slug = $brand->name !== $request->name
            ? generateSlug(Brand::class, $request->name, 'slug', $brand->id)
            : $brand->slug;

        // image upload (only if exists)
        if ($request->hasFile('image')) {
            $nameGen = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $image = $request->file('image')->storeAs('brands', $nameGen, 'public');
            // delete old image
            if ($brand->image && Storage::disk('public')->exists($brand->image)) {
                Storage::disk('public')->delete($brand->image);
            }
            $brand->image = $image;
        }

        $brand->name = $request->name;
        $brand->slug = $slug;
        $brand->status = $request->status;
        $brand->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Brand updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        // Delete image
        if ($brand->image && Storage::disk('public')->exists($brand->image)) {
            Storage::disk('public')->delete($brand->image);
        }
        $brand->delete();
        return response()->json([
                'status' => 'success',
                'message' => 'Brand updated successfully'
            ]);
    }
}
