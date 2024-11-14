<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function detail($productId)
    {
        $product = Product::find($productId);
        $isFavorite = false;
        if (Auth::check()) {
            $isFavorite = Favorite::where('user_id', Auth::id())
                                    ->where('product_id', $product->id)
                                    ->exists();
        }
        return view('user.product.detail', [
            'product' => $product, 
            'isFavorite' => $isFavorite
        ]);
    }
}
