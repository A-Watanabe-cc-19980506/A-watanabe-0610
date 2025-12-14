<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();

        $favoriteProducts = auth()->check()
            ? auth()->user()->favorites()->get()
            : collect(); 

        return view('user.top', compact('products', 'categories', 'favoriteProducts'));
    }
}
