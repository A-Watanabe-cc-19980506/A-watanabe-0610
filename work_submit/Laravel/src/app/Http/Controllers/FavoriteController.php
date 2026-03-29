<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // お気に入り一覧ページ
    public function index()
    {
        $favoriteProducts = Auth::check()
            ? Auth::user()->favoriteProducts()->get()
            : collect();

        return view('favorites.index', compact('favoriteProducts'));
    }

    // お気に入り追加/削除トグル
    public function toggle(Product $product)
    {
        $user = User::findOrFail(Auth::id());

        if ($user->favoriteProducts()->where('product_id', $product->id)->exists()) {
            $user->favoriteProducts()->detach($product->id);
            $status = 'removed';
        } else {
            $user->favoriteProducts()->attach($product->id);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
}
