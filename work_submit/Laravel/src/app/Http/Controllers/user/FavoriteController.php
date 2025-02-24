<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // お気に入りの登録処理
    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $userId = Auth::id();
        $favorite = Favorite::where('user_id', $userId)->where('product_id', $productId)->first();
        if ($favorite) {
            return response()->json(['status' => 'already exists'], 409);
        }
        Favorite::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
        return response()->json(['status' => 'added'], 201);
    }
    // お気に入りの解除処理
    public function remove($productId)
    {
        $userId = Auth::id();
        $favorite = Favorite::where('user_id', $userId)->where('product_id', $productId)->first();

        if (!$favorite) {
            return response()->json(['status' => 'not found'], 404);
        }

        $favorite->delete();
        return response()->json(['status' => 'removed'], 200);
    }
};
