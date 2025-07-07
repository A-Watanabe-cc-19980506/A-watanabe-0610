<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index() {
    $categories = \App\Models\Category::all();
    $products = \App\Models\Product::where('display_flg', 1)->with('category')->get();
    return view('product.index', compact('categories', 'products'));
}

    public function show($id) {
        $product = Product::where('display_flg', 1)->findOrFail($id);
        $categories = Category::all();
        return view('products.show', compact('product','categories'));
    }
    public function category($id)
    {
       $category = \App\Models\Category::findOrFail($id);
       $products = \App\Models\Product::where('category_id', $id)
        ->where('display_flg', 1)
        ->get();
    return view('products.category', compact('category', 'products'));
    }
    public function userIndex() {
     $products = \App\Models\Product::all();
    return view('admin.user.index', compact('products'));
   }
   
}