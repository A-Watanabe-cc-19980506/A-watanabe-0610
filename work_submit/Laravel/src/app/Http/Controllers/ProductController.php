<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // 商品詳細
    public function show(Product $product)
    {
        return view('product.detail', compact('product'));
    }

    // カテゴリ別商品一覧
    public function category(Category $category)
    {
        $products = $category->products()->get();
        $categories = Category::all();
        return view('user.category', compact('products', 'categories', 'category'));
    }

    // お気に入り登録
    public function favoriteStore($productId)
    {
        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $productId,
        ]);

        return response()->json(['status' => 'added']);
    }

    // お気に入り解除
    public function favoriteDestroy($productId)
    {
        Favorite::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['status' => 'removed']);
    }
}
