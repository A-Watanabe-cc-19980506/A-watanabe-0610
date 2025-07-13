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
        $categories = \App\Models\Category::all();
        $products = \App\Models\Product::where('display_flg', 1)->with('category')->get();

        $favorite_products = [];
        if (auth()->check()) {
            $favoriteProductIds = auth()->user()->favorites()->pluck('product_id');
            $favorite_products = \App\Models\Product::whereIn('id', $favoriteProductIds)->get();
        }

        return view('home', compact('categories', 'products', 'favorite_products'));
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
