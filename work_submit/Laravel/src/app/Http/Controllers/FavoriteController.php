<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{

    public function toggle(Product $product)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'ログインが必要です。', 'status' => 'unauthenticated'], 401);
        }

        $user = Auth::user();

        if ($user->isFavoriting($product)) {
            Favorite::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->delete();
            return response()->json(['message' => 'お気に入りから削除しました。', 'status' => 'removed']);
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            return response()->json(['message' => 'お気に入りに追加しました。', 'status' => 'added']);
        }
    }
}