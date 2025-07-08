<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories = Category::all();
        $products   = Product::all();
        $user = Auth::user();

        $favoriteProducts = $user
            ? $user->favorites()->get()
            : collect();

        return view('home', compact('categories','products','user', 'favoriteProducts')); 
    }
}
