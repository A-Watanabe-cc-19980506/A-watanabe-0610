<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function add($id)
    {
        $user = Auth::user();
        // DBにあるか確認
        $product = Product::findOrFail($id);

        if (!$user->favorites()->where('product_id', $id)->exists()) {
            $user->favorites()->attach($id);
        }
        return response()->json(['favorited' => true]);
    }
    // 解除
    public function destroy($id)
    {
        $user = Auth::user();
        $product = Product::findOrFail($id);

        $user->favorites()->detach($id);

        return response()->json(['favorited' => false]);
    }
}
