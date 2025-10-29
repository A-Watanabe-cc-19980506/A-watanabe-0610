<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // 商品詳細画面表示
    public function show(Product $product)
    {
        // お気に入りの初期値（未お気に入り）
        $isFavorited = false;

        // ユーザーがログインしている場合のみ、お気に入り状態を確認する
        if (Auth::check()) {
            $isFavorited = Auth::user()->favorites()->where('product_id', $product->id)->exists();
        }

        return view('user.product.show', [
            'product' => $product,
            'isFavorited' => $isFavorited,
        ]);
    }
}
