<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function detail(Product $product)
    {
        $isFavorite =false;
        $isDetail = true;

        if(auth()->check()) {
            $isFavorite = \App\Models\Favorite::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->exists();
        }
        return view('detail', compact('product', 'isFavorite', 'isDetail'));
    }
}
