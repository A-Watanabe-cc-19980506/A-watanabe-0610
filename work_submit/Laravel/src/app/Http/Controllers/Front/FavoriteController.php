<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function store(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->favorites()->syncWithoutDetaching([$product->id]);

        return response()->json([
            'favorited'  => true,
            'product_id' => $product->id,
        ]);
    }

    public function destroy(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->favorites()->detach($product->id);

        return response()->json([
            'favorited'  => false,
            'product_id' => $product->id,
        ]);
    }
}
