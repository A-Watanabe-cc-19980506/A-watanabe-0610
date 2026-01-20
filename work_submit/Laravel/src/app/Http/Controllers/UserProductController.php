<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
    public function show(Product $product)
    {
        $isFavorite = false;

        if (Auth::check()) {
            $isFavorite = Auth::user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('user.products_show', compact('product', 'isFavorite'));
    }
}

