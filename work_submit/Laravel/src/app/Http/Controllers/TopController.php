<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class TopController extends Controller
{
    public function index()
    {
        
        $products = Product::with('category')->orderBy('id', 'asc')->get();
        $categories = Category::all();

        
        return view('register.top', compact('products', 'categories'));
    }
}