<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('home.products.index', compact('products'));
    }

    public function show(Product $product)
{
    $isFavorited = $product->isFavoritedBy(auth()->user());

    return view('home.products.show', compact(
        'product',
        'isFavorited'
    ));
}
}

