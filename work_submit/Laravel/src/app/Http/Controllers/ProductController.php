<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $isFavorite = false;
        $isDetail = true;

        if (auth()->check()) {
            $isFavorite = Favorite::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('products.show', compact('product', 'isFavorite', 'isDetail'));
    }
}
