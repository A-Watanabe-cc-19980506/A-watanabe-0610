<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProductController extends Controller
{
    // ユーザー画面トップ（商品一覧）
    public function index()
    {
        $products = Product::all();
        // お気に入り商品IDを入れる箱
        $favoritedProductIds = [];

        // ログインしてたらお気に入り取得
        if (Auth::check()) {
            $favoritedProductIds = Auth::user()
                ->favorites()
                ->pluck('products.id')
                ->toArray();
        }

        // 各商品に is_favorited を追加
        $products->transform(function ($product) use ($favoritedProductIds) {
            $product->is_favorited = in_array($product->id, $favoritedProductIds);
            return $product;
        });
        
        $isAdmin = Auth::check() && Auth::user()->role === User::ADMIN;

        return view('user.index', compact('products', 'isAdmin'));
    }

    //商品詳細
    public function show($product_id)
    {
        $product = Product::findOrFail($product_id);

        $isFavorited = false;

        if (Auth::check()) {
            $isFavorited = Favorite::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('user.products.show', compact('product', 'isFavorited'));
    }
}
