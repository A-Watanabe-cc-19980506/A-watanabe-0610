<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User; // ← Userモデルのuse宣言を追加
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $user_id = Auth::id(); 
        $product_id = $request->input('product_id');

        $existingFavorite = Favorite::where('product_id', $product_id)
            ->where('user_id', $user_id)
            ->first();

            if (!$existingFavorite) {
                $favorite = new Favorite();
                $favorite->product_id = $product_id;
                $favorite->user_id = $user_id;
                $favorite->save();
            } else {
                // すでにお気に入りに追加されている場合、削除する場合の処理
                $existingFavorite->delete();
            }
        return response()->json([
            'existingFavorite' => !$existingFavorite,  // お気に入りの状態を返す
            'product_id' => $product_id
        ]);      

    }
}
