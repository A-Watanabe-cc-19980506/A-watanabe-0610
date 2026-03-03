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
        // 登録商品を取得
        $products = Product::latest()->get();
        // カテゴリを取得
        $categories = Category::latest()->get();
        //お気に入り デフォルト空
        $favoriteProducts = collect();
        //ログイン状態でお気に入りの取得する
        if (auth()->check()) {
            $favoriteProducts = auth()->user()
                ->favoriteProducts()
                ->with('category')
                ->get();
        }

        return view('user.user', compact('products', 'categories', 'favoriteProducts'));
        
    }
}