<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
  //商品登録処理
 public function store($product_id)
{
    $user_id = auth()->id();

    Favorite::firstOrCreate([
        'user_id' => $user_id,
        'product_id' => $product_id,
    ]);

    return response()->json(['success' => true]);
}

public function destroy($productId)
{
    $userId = auth()->id();

    $deleted = Favorite::where('user_id', $userId)
                       ->where('product_id', $productId)
                       ->delete();

    return response()->json(['success' => (bool)$deleted]);
}
}

