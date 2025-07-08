<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function favorite(Product $product)
    {
        Auth::user()->favorites()->syncWithoutDetaching([$product->id]);
        return response()->json(['status' => 'favorited']);
    }

    public function unfavorite(Product $product)
    {
        Auth::user()->favorites()->detach($product->id);
        return response()->json(['status' => 'unfavorited']);
    }

    public function toggle(Request $request, Product $product)
    {
        $user = auth()->user();

        if ($request->input('_method') === 'DELETE') {
            $user->favorites()->detach($product->id);
            return response()->json(['status' => 'removed']);
        } else {
            $user->favorites()->syncWithoutDetaching([$product->id]);
            return response()->json(['status' => 'added']);
        }
    }
}

