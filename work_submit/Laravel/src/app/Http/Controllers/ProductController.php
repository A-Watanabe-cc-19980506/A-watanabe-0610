<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
{
    $categories = \App\Models\Category::all();
    $products = \App\Models\Product::where('display_flg', 1)->with('category')->get();

    $favorite_products = [];
    if (auth()->check()) {
        $favoriteProductIds = auth()->user()->favorites()->pluck('product_id');
        $favorite_products = \App\Models\Product::whereIn('id', $favoriteProductIds)->get();
    }

    return view('home', compact('categories', 'products', 'favorite_products'));
}

    public function show($id)
    {
        $product = Product::where('display_flg', 1)->findOrFail($id);
        $is_favorite = false;
        if (auth()->check()) {
            $user_id = auth()->id();
            $is_favorite = \App\Models\Favorite::where('user_id', $user_id)
                ->where('product_id', $product->id)
                ->exists();
        }
        return view('products.show', compact('product', 'is_favorite'));
    }
    public function category($id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $products = \App\Models\Product::where('category_id', $id)
            ->where('display_flg', 1)
            ->get();
        return view('products.category', compact('category', 'products'));
    }
    public function userIndex()
    {
        $products = \App\Models\Product::all();
        return view('admin.user.index', compact('products'));
    }
    public function favoriteList()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();

        $favoriteProductIds = $user->favorites()->pluck('product_id');

        $favorite_products = \App\Models\Product::whereIn('id', $favoriteProductIds)->get();

        return view('favorites.index', compact('favorite_products'));
    }
}
