<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function favorite(Request $request)
    {
        $user_id = Auth::user()->id;
        $product_id = $request->input('product_id');
        $status = $request->input('status');

        if($status == 1){
            Favorite::create
            ([
                'user_id' => $user_id,
                'product_id' => $product_id,
            ]);

        }else{
            $favorite = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();
            $favorite->delete();        
        }
        return response()->json();
    }
}
