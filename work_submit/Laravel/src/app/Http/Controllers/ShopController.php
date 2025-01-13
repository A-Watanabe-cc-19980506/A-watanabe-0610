<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    // トップページ（商品一覧）を表示する
    public function top() {
        $products = Product::all();
        $favoriteProducts = auth()->check()
            ? Product::whereIn('id', optional(auth()->user())->favorites()->pluck('product_id'))->get()
            : collect(); 
        $categories = Category::all();
        return view('shop.top')->with(compact('products', 'favoriteProducts', 'categories'));
    }

    // 商品詳細を表示する
    public function show(string $productId) {
        $product = Product::with('category')->findOrFail($productId);

        $isFavorite = auth()->user()
            ? optional(auth()->user())->favorites()->where('product_id', $product->id)->exists()
            : false;

        return view('shop.show', compact('product', 'isFavorite'));
    }

    // カテゴリーに所属する商品一覧を表示する
    public function categoryList(string $categoryId) {
        $category = Category::with('products')->findOrFail($categoryId);
        $products = $category->products;
        return view('shop.category-products', compact('category', 'products'));
    }
}
