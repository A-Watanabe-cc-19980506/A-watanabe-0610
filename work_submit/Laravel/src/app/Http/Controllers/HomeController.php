<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Notification;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::all();

        return view('home', compact('categories', 'products'));
    }
    public function favoriteList()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();

        $favorite_products = Product::whereIn('id', $user->favorites()->pluck('product_id'))->get();

        return view('favorites.index', compact('favorite_products'));
    }
}
