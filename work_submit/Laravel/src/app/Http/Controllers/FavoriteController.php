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

        $result = $user->favoritedProducts()->toggle($product->id);


        if (count($result['attached']) > 0) {
            $status = 'added';
            $message = 'お気に入りに追加しました。';
        } else {
            $status = 'removed';
            $message = 'お気に入りから削除しました。';
        }
            return response()->json(['message' => $message, 'status' => $status]);
        }
}