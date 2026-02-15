<?php

namespace App\Http\Controllers;
use App\Models\Favorite;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    //すでにお気に入り追加の確認
    public function store(Product $product)
    {
        Favorite::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back();
    }

    public function destroy(Product $product)
    {
        Favorite::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->delete();

        return back();
    }

}
