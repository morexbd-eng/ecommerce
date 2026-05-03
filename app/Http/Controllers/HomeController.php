<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('status', 1)->orderBy('name', 'asc')->get();
        if ($request->has('search')) {
            $products = Product::where('status', 1)
                ->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%')
                ->orWhere('sku', 'like', '%' . $request->search . '%')
                ->orderBy('id', 'asc')->get();
        }
        return view('frontend.pages.home', compact('products'));
    }
}
