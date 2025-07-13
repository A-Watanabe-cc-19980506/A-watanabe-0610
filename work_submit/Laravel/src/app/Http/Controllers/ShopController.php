<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;


class ShopController extends Controller
{
    public function index() {
        $products = Product::all();
        $categories = Category::all();
        $favorites = collect(); 
        if (Auth::check()) {
            $favorites = auth()->user()->favorites;
        }
        return view('shop.index', compact('products','favorites','categories'));
    }

    public function show(Product $product){
        return view('shop.show', compact('product'));
    }

    public function category_list(Category $category){

        $products = $category->products()->get();

        return view('shop.category.list', compact('products', 'category'));
    }
}