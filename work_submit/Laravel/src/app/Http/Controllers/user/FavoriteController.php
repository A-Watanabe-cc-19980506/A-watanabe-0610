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
        $user_id = Auth::user()->id;
        $product_id = $request->product_id;
        $already_favorited = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();
        if (!$already_favorited) {
            $favorite = new Favorite;
            $favorite->product_id = $product_id;
            $favorite->user_id = $user_id;
            $favorite->save();
        } else {
            Favorite::where('product_id', $product_id)->where('user_id', $user_id)->delete();
        }
    }
}
