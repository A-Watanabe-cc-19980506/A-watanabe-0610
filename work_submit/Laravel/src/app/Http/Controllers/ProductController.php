<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{
    //商品一覧（トップ）
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.table', compact('products'));
    }
    //商品詳細表示（トップ）
    public function show(Product $product)
    {
        $product->load('category');
        return view('product.detail', compact('product'));
    }
}