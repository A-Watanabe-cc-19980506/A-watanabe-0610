<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    public function toggle($productId)
    {
        $user = auth()->user();

        // 既にお気に入りかチェック
        $favorite = Favorite::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($favorite) {
            // お気に入り済み→解除
            $favorite->delete();
            $status = 'removed';
        } else {
            // お気に入りじゃない→登録
            Favorite::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
}
