<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * 商品詳細ページ
     */
    public function show($id)
    {
        $product     = Product::findOrFail($id);
        $isFavorited = Auth::check()
            ? Auth::user()->favorites()->where('product_id', $id)->exists()
            : false;

        return view('products.show', compact('product','isFavorited'));
    }
}