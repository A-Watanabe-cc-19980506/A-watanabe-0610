<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
use Auth;


class TopDetailController extends Controller
{
    public function topView()
    {
        $products = Product::all()->toArray();
        $categories = Category::all()->toArray();
        $user = Auth::user();

        if(isset($user))
        {
        $favorites = $user->favorited_product()->get()->toArray();
        return view('user.top', compact('products','favorites','categories'));
        }
        else
        {
            return view('user.top', compact('products','categories'));
        }  
    }
}      

