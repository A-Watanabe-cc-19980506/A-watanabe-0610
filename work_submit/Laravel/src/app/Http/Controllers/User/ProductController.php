<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // 商品一覧ページ（TOP画面で全商品表示用）
    public function index()
    {
        $products = Product::all();
        return view('user.products.index', compact('products'));
    }

    // 商品詳細ページを表示
    public function show($id)
    {
        $product = Product::find($id);
        return view('user.products.show', compact('product'));
    }

}
