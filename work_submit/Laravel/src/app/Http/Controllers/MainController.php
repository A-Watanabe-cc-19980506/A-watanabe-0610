<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Notification;
use App\Models\User;
use App\Models\Category;

class MainController extends Controller
{
    public function main()
    {
        $products = Product::select('id','name','price','image_path')->get();

        $favoriteProducts = collect();

        if (Auth::check()) {
            $favoriteProducts = Product::select(
                'products.id',
                'products.name',
                'products.price',
                'products.image_path'
            )
            ->join('favorites', 'products.id', '=', 'favorites.product_id')
            ->where('favorites.user_id', Auth::id())
            ->get();
        }

        $categories=Category::all();
        return view('main', compact('products','favoriteProducts', 'categories'));
    }
}
