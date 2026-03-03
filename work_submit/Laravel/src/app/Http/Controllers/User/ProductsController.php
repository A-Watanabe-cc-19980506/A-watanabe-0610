<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index',compact('products'));
    }

    public function show(Product $product)
    {
        $favorited = $product->favorited(auth()->user());

        return view('home.products.show',compact(
            'product','favorited'
        ));
    }
}
