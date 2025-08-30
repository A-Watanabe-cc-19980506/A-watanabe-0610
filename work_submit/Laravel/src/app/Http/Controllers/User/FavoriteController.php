<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Product $product, Request $request)
    {
        $user   = $request->user();
        $exists = $user->favorites()->whereKey($product->id)->exists();

        $exists
           ? $user->favorites()->detach($product->id)
           : $user->favorites()->attach($product->id);

        return response()->json(['ok' => true, 'isFav' => ! $exists]);
    }
}
