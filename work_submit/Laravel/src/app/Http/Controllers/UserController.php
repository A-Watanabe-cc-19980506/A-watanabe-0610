<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Favorite;


class UserController extends Controller
{
    public function index()
    {
        $products = Product::all();

        $user = auth()->user();
        $favorites = $user
            ? $user->favorites()->with('product')->get()
            : collect();

        $categories = Category::with('products')->get();

        return view('home', compact('products', 'favorites', 'categories'));
    }


}
