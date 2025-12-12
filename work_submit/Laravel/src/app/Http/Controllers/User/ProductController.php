<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $isFavorited = false;

        if (Auth::check()) {
            $isFavorited = Auth::user()
                ->favorites()
                ->where('product_id', $product->id)
                ->exists();
        }
        $user = auth()->user();
        $isFavorited = false;

        if ($user) {
            $isFavorited = $user->favorites()->where('product_id', $product->id)->exists();
        }

        return view('user.show', compact('product', 'isFavorited'));
    }
}