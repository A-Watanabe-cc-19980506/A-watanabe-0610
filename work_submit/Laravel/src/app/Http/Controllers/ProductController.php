<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;

class ProductController extends Controller
{
    // トップ画面表示
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();

        $favorites = collect();
        if (auth()->check()) {
            $favorites = Favorite::with('product')
                ->where('user_id', auth()->id())
                ->get();
        }

        return view('product.index', compact('products', 'categories', 'favorites'));
    }

    // 商品詳細
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $isFavorite = false;

        if (auth()->check()) {
            $isFavorite = Favorite::where('user_id', auth()->id())
                ->where('product_id', $id)
                ->exists();
        }

        return view('product.show', compact('product', 'isFavorite'));
    }
}
