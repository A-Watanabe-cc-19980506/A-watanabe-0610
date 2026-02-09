<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        // Ajax & ログイン前提
        $user = Auth::user();
        $productId = $request->product_id;

        // すでにお気に入りか？
        if ($user->favoriteProducts()->where('product_id', $productId)->exists()) {
            // 解除
            $user->favoriteProducts()->detach($productId);
            $status = 'removed';
        } else {
            // 登録
            $user->favoriteProducts()->attach($productId);
            $status = 'added';
        }

        return response()->json([
            'status' => $status
        ]);
    }
}
