<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * 一般ユーザーのトップページを表示する。
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // 一覧タブ用の全商品
        $products = Product::all();

        // カテゴリタブ用の全カテゴリ
        $categories = Category::all();

        // お気に入りタブ用の商品
        $favoriteProducts = collect(); // 未ログイン時のための空のコレクション
        // ログイン済みユーザーのお気に入り商品を取得
        if (Auth::check()) {
            $favoriteProducts = Auth::user()->favorites;
        }

        return view('user.index', [
            'products' => $products,
            'categories' => $categories,
            'favoriteProducts' => $favoriteProducts,
        ]);
    }
}
