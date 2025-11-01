<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    //登録
    public function store(Request $request)
    {
        $user = auth()->user();
        $user->favorites()->attach($request->product_id);
        return response()->json(['status' => 'added']);
    }

    //削除
    public function destroy(Request $request, $product_id)
    {
        $user = auth()->user();

        if ($product_id) {
            $user->favorites()->detach($product_id);
            return response()->json(['status' => 'removed']);
        }
        return response()->json(['status' => 'error', 'message' => 'product_id is missing'], 400);
    }
}