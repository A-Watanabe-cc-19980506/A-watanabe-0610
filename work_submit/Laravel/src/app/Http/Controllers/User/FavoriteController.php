<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    // お気に入り一覧
    public function index()
    {
        $products = Product::all();

        // ログインしてる場合はお気に入りも取得
        $favorites = null;
        if (auth()->check()) {
            $favorites = auth()->user()->favorites()->get();
        }
        return view('user.home', compact('products', 'favorites'));
    }

    // お気に入り登録
    public function store(Request $request)
    {
        $user = auth()->user();
        $user->favorites()->attach($request->product_id);
        return response()->json(['status' => 'added']);
    }

    // お気に入り削除
    public function destroy(Request $request)
    {
        $user = auth()->user();
        $user->favorites()->detach($request->product_id);
        return response()->json(['status' => 'removed']);
    }
}
