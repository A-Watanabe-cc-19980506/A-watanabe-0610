<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class UserController extends Controller
{
    public function user()
    {
        // 商品一覧
        $products = Product::orderBy('id', 'asc')->get();

        // カテゴリ一覧
        $categories = Category::with('products')->get();

        // お気に入り一覧
        $favoriteProducts = collect();
        if(auth()->check()){
            $favoriteProducts = auth()->user()->favoriteProducts()->get();
        }

        return view('top', compact('products', 'favoriteProducts', 'categories'));
    }
}
