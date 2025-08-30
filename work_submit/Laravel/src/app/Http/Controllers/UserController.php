<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\category;

class UserController extends Controller
{
    public function user()
    {
        $products = Product::orderBy('id', 'asc')->get();
        $favoriteProducts =collect();
        if(auth()->check()){
            $favoriteProducts = auth()->user()->favoriteProducts()->get();
             $categories = Category::with('products')->get();
        }
        return view('top', compact('products', 'favoriteProducts'));
    }

}
