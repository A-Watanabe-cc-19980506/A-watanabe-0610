<?php

namespace App\Http\Controllers\UserArea;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class UserProductController extends Controller
{
    // トップページ 一覧表示
    public function index()
    {
        $products = Product::orderBy('id', 'asc')->get();

        $categories = Category::all();

        $favorites = null;
        if (auth()->check()) {
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $favorites = $user->favorites()->get();
        }

        return view('user.top', compact('products', 'favorites', 'categories'));
    }



    // 商品詳細
    public function show(Product $product)
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if ($user) {
            $user->load('favorites');
        }

        return view('user.show', compact('product'));
    }
}
