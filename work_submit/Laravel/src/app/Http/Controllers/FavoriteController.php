<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User; // ← Userモデルのuse宣言を追加
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request)
{
    // 認証済みユーザーを取得
    $user_id = $request->input('user_id');
    $product_id = $request->input('product_id');

    // まだお気に入りに登録されていない場合は追加
    $favorite = new Favorite();
    $favorite->product_id = $product_id;
    $favorite->user_id = $user_id;
    $favorite->save();

    return redirect()->route('productinfo', ['id' => $product_id]); // productinfo ページにリダイレクト
}


public function destroy(Request $request)
{
    // 認証済みユーザーを取得
    $user_id = $request->input('user_id');
    $product_id = $request->input('product_id');

    // お気に入りを削除
    $existingFavorite = Favorite::where('product_id', $product_id)
        ->where('user_id', $user_id)
        ->first();

        $existingFavorite->delete();

    // 削除後、商品詳細ページにリダイレクト
    return redirect()->route('productinfo', ['id' => $product_id]);
}
}
