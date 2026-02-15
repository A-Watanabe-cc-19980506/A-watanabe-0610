<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;
class UserController extends Controller
{
    public function index()
    {
        // 登録商品を取得する
        $products = Product::latest()->get();
        // top.blade.phpに$productsを渡す
        return view('top', compact('products'));
    }
}
