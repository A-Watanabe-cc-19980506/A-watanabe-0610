<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category; 
use Illuminate\Support\Facades\Auth; 

class HomeController extends Controller
{
    // トップ画面の表示
    public function index()
    {
        // 商品一覧
        $products = Product::all();

        // お気に入り（ログインしているときだけ取得）
        $favorites = [];
        if (Auth::check()) {
            $favorites = Auth::user()->favoriteProducts()->get();
        }

        //カテゴリ  
        $categories = Category::all();

        return view('user.home', compact('products', 'favorites', 'categories'));
    }
}
