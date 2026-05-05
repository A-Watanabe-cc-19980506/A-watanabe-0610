<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
 // 一覧
    public function index()
    {
        $products = Auth::user()
            ->favorites()
            ->latest()
            ->get(); 

        return view('favorites.index', compact('products'));
    }

    // 登録
    public function store($product_id)
    {
        $user = Auth::user();

        // 重複防止
        $user->favorites()->syncWithoutDetaching([$product_id]);

        return response()->json(['status' => 'added']);
    }

    // 解除
    public function destroy($product_id)
    {
        $user = Auth::user();

        $user->favorites()->detach($product_id);

        return response()->json(['status' => 'removed']);
    }
}