<?php

namespace App\Http\Controllers;
;
use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function store(Product $product)
    {
        $userId = auth()->id();

        $exists = Favorite::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->exists();
        
        if (!$exists) {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $product->id,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    public function destroy(Product $product)
    {
        $userId = auth()->id();

        Favorite::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->delete();

        return response()->json(['status' => 'ok']);    
    }
}
