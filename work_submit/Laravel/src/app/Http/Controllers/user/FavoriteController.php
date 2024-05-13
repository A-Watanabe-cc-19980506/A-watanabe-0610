<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // お気に入りの追加または削除を行う
    public function favorite(Request $request)
    {
        $user_id = Auth::user()->id; // 1. ログインユーザーのidを取得
        $product_id = $request->product_id; // 2. 投稿idを取得
        $already_liked = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first(); // 3. すでにお気に入りに登録されているか確認

        if (!$already_liked) { // 4. もしまだお気に入りに登録されていなければ
            $favorite = new Favorite; // Favoriteモデルのインスタンスを作成
            $favorite->product_id = $product_id; // インスタンスにproduct_idとuser_idをセット
            $favorite->user_id = $user_id;
            $favorite->save(); // データベースに保存
        } else { // 5. もしすでにお気に入りに登録されていれば、お気に入りから削除
            Favorite::where('product_id', $product_id)->where('user_id', $user_id)->delete();
        }
    }
}
