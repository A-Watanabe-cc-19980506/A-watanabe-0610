<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;

class ProductController extends Controller
{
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
