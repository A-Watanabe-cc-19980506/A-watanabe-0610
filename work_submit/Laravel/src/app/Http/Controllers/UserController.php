<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
class UserController extends Controller
{
    public function index()
    {
        // 登録商品を取得する
        $products = Product::latest()->get();
        // カテゴリを取得する
        $categories = Category::latest()->get();
        //お気に入りはデフォルト空
        $favoriteProducts = collect();
        //ログイン状態でお気に入りの取得する
        if (auth()->check()) {
            $favoriteProducts = auth()->user()
                ->favoriteProducts()
                ->with('category')
                ->get();
        }
        // top.blade.phpに$を渡す
        return view('top', compact('products', 'categories', 'favoriteProducts'));
    }
}
