<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category; 
use Illuminate\Support\Facades\Auth; 

class UserController extends Controller
{
    //home画面
    public function home(){
        $products = Product::all();

        $favorites = [];
        if (Auth::check()) {
            $favorites = Auth::user()->favoriteProducts()->get();
        }

        $categories = Category::all();

        return view('user.home', compact('products', 'favorites', 'categories'));
    }
}