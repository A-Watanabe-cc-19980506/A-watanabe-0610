<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class UserController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('user.user_index', compact('products'));// ここに作った一般ユーザー用トップ画面
    }

     public function show(Product $product)
    {
        return view('user.product_detail', compact('product'));
    }
}