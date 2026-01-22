<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $favorites = Favorite::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->pluck('product');

        return view('user.favorites_index', compact('favorites'));
    }

    public function toggle(Product $product)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'ログインが必要です'], 401);
        }

        $exists = $user->favorites()->where('product_id', $product->id)->exists();

        if ($exists) {
            $user->favorites()->where('product_id', $product->id)->delete();
            return response()->json(['status' => 'removed']);
        } else {
            $user->favorites()->create([
                'product_id' => $product->id,
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}
