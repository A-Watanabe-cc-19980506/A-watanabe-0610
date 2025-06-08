<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
    $categories = \App\Models\Category::all();
    $products = \App\Models\Product::where('display_flg', 1)->with('category')->get();
    return view('product.index', compact('categories', 'products'));
}

    public function detail($id) {
        $product = Product::where('display_flg', 1)->findOrFail($id);
        return view('product.detail', compact('product'));
    }
    public function category($id)
    {
       $category = \App\Models\Category::findOrFail($id);
       $products = \App\Models\Product::where('category_id', $id)
        ->where('display_flg', 1)
        ->get();
    return view('product.category', compact('category', 'products'));
    }
    public function userIndex() {
     $products = \App\Models\Product::all();
    return view('admin.user.index', compact('products'));
   }
   
}