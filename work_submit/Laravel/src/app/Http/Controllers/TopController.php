<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Collection;

class TopController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('id', 'asc')
            ->get();

        $categories = Category::all();

        $favorites = collect();

        if (auth()->check()) {
            $favorites = Favorite::where('user_id', auth()->id())
                ->whereHas('product')  
                ->with('product.category')
                ->get();
        }

        return view('register.top', [
            'products'   => $products,
            'categories' => $categories,
            'favorites'  => $favorites,
        ]);
    }
}