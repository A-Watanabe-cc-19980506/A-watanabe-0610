<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function add($id)
    {
        $user = Auth::user();

        if ($user->favorites()->where('product_id', $id)->exists()) {
            // すでにお気に入りなら解除
            $user->favorites()->detach($id);
        } else {
            // そうでなければ追加
            $user->favorites()->attach($id);
        }

        return back(); // 元のページに戻る
    }
}
