<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // お気に入り登録
    public function store(Product $product)
    {
        $user = Auth::user();
        $user->favorites()->syncWithoutDetaching($product->id);

        return response()->json([
            'isFavorited' => true, // 登録済み状態
            'user_id' => $user->id,
            'product_id' => $product->id
        ]);
    }


    // お気に入り解除
    public function destroy(Product $product)
    {
        $user = Auth::user();
        $user->favorites()->detach($product->id);

        return response()->json([
            'isFavorited' => false, // 未登録状態
            'user_id' => $user->id,
            'product_id' => $product->id
        ]);
    }
}
