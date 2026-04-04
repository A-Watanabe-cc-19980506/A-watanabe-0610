<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class UserController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();

        $products = collect();
        $favoriteProducts = collect();

        if (auth()->check()) {
            $products = Product::orderBy('id', 'asc')->get();
            $favoriteProducts = auth()->user()->favoriteProducts()->get();
        }

        return view('top', compact('products', 'favoriteProducts', 'categories'));
    }
}
