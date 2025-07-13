<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    // お気に入り登録
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        return back();
    }

    // お気に入り解除
    public function destroy($product_id)
    {
        Favorite::where('user_id', auth()->id())
            ->where('product_id', $product_id)
            ->delete();

        return back();
    }
}
