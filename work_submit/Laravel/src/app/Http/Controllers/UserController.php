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

        $favoriteProducts = collect();
        if (Auth::check()) {
            $favoriteProducts = Auth::user()
                ->favoriteProducts()
                ->get();
        }

        return view('home.index', compact('products', 'favoriteProducts','categories'));
    }

    public function show(Product $product)
    {
        // favoriteProductsをロード 
        if (Auth::check()) {
            Auth::user()->load('favoriteProducts');
        }

        return view('user.product.show', compact('product'));
    }
    public function category(Category $category)
    {
        $products = Product::where('category_id', $category->id)->get();
        $categories = Category::all(); 
        $favoriteProducts = collect();
        if (Auth::check()) {
            $favoriteProducts = Auth::user()
                ->favoriteProducts()
                ->get();
        }

        return view('home.index', compact('products', 'category','categories','favoriteProducts'));
    }
}