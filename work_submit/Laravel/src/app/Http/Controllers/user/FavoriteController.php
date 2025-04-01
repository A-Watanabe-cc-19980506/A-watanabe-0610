<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function favorite(Request $request)
    {
        $favorite = Favorite::all();
        $user_id = Auth::id();
        $product_id = $request["product_id"];
        $alreadyLiked = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();

        if (!$alreadyLiked) {
            $favorite = new Favorite();
            $favorite->user_id = $user_id;
            $favorite->product_id = $product_id;
            $favorite->save();
        } else {
            Favorite::where('product_id', $product_id)->where('user_id', $user_id)->delete();
        }
        return response()->json($favorite);
    }
}
