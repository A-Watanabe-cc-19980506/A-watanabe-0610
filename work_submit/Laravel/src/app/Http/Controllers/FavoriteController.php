<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{
    // お気に入り一覧
    public function index()
    {
        $favorites = Favorite::with('product')
            ->where('user_id', auth()->id())
            ->get();
        return view('favorite.index', compact('favorites'));
    }

    // お気に入り登録
    public function store(Request $request)
    {
        Favorite::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        return response()->json(['status' => 'added']);
    }

    // お気に入り解除
    public function destroy($id)
    {
        Favorite::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();

        return response()->json(['status' => 'removed']);
    }
}
