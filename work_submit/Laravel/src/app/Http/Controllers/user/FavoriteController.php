<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    //お気に入り登録処理
    public function favorite(Request $request){
        $user_id = Auth::id();
        $product_id = $request->input('product_id');
        $favorite = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();
        if($favorite){
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        }else{
            Favorite::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
              ]);
              return response()->json(['status' => 'added']);         
        }
    } 
}
