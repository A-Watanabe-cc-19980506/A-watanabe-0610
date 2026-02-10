<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function store($product_id)
    {
        Favorite::create([
            'user_id' => Auth::id(),
            'product_id' => $product_id,
        ]);

        return response()->json([
            'status' => 'ok',
        ]);
    }

    public function destroy($product_id)
    {
        Favorite::where('user_id', Auth::id())
            ->where('product_id', $product_id)
            ->delete();

        return response()->json([
            'status' => 'deleted',
        ]);
    }
}
