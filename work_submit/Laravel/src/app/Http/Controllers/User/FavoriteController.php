<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller {

  public function create($product) {
    Favorite::create([
      'user_id' => Auth::id(),
      'product_id' => $product,
    ]);

    return response() -> json([
      'status' => 'ok',
    ]);
  }

  public function destroy($product) {
    Favorite::where('user_id', Auth::id()) ->where('product_id', $product) -> delete();

    return response() -> json([
      'status' => 'deleted',
    ]);
  }
}