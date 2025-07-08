<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * 商品詳細ページ
     */
    public function show($id)
    {
        $product     = Product::findOrFail($id);
        $isFavorited = Auth::check()
            ? Auth::user()->favorites()->where('product_id', $id)->exists()
            : false;

        return view('products.show', compact('product','isFavorited'));
    }

    public function favoriteList()
    {
        $user = Auth::user();
        $products = $user->favorites()->with('product')->get()->pluck('product');

        return view('products.favorite', compact('products'));
    }

    public function category($id)
    {
        $category = Category::findOrFail($id);
        $products = $category->products()->get();

        return view('category.index', compact('category', 'products'));
    }
}