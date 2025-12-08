<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // お気に入り一覧ページ
    public function index()
    {
        $favoriteProducts = Auth::check() 
            ? Auth::user()->favoriteProducts()->get() 
            : collect();

        return view('favorites.index', compact('favoriteProducts'));
    }

    // ★ お気に入り追加/削除トグル
    public function toggle(Product $product)
    {
        $user = Auth::user();

        if ($user->favoriteProducts()->where('product_id', $product->id)->exists()) {
            // すでにお気に入りなら削除
            $user->favoriteProducts()->detach($product->id);
            $status = 'removed';
        } else {
            // 登録
            $user->favoriteProducts()->attach($product->id);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
}

