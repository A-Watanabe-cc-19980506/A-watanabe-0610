<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserproductController extends Controller
{
    public function detail($id)
    {
        $products = Product::find($id);
        $image = Product::all();

        $products->price *= 1.10;

        $favorite = Favorite::all();
        $user_id = Auth::id();
        $product_id = $id;
        $alreadyLiked = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();


        return view('user.detail', compact('products', 'alreadyLiked' ));
    }

    
}