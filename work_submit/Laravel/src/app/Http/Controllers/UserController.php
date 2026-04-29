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

    public function show(Product $product)
    {
        if (auth()->check()) {
            $isFavorite = Favorite::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        } else {
            $isFavorite = false;
        }

        return view('products.show', compact('product', 'isFavorite'));
    }

}
