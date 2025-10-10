<?php

namespace App\Http\Controllers\UserArea;

use App\Http\Controllers\Controller;
use App\Models\Product;

class FavoriteController extends Controller
{
    // お気に入り登録
    public function store(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->favorites()->attach($product->id);
        return response()->json(['status' => 'added']);
    }

    // お気に入り解除
    public function destroy(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->favorites()->detach($product->id);

        return response()->json(['status' => 'removed']);
    }
}