<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request,Product $product){
        $user_id = Auth::id();

        // お気に入りか確認
        $favorite = Favorite::where('user_id',$user_id)
            ->where('product_id',$product->id)
            ->first();

        if ($favorite){
            // 削除
            $favorite->delete();
            $favorited = false;
        }else{
            // 追加
            Favorite::create([
                'user_id'=>$user_id,
                'product_id'=>$product->id,
            ]);
            $favorited = true;
        }

        //Javascriptに結果返す
        return response()->json(['favorited' => $favorited]); 
    }
}
