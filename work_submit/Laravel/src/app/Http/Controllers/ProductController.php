<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function detail($id)
    {
        $product = Product::with('category')->findOrFail($id);

        $isFavorite = false;

        if (auth()->check()) {
            $isFavorite = auth()->user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('products.detail', compact('product', 'isFavorite'));
    }
}