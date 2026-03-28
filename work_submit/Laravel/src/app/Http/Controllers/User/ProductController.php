<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProductController extends Controller {
  public function index() {
    $products = Product::all();
    $favoritedProductIds = [];

    if (Auth::check()) {
      $favoritedProductIds = Auth::user()
      ->favorites()
      ->pluck('products.id')
      ->toArray();
    }

    $products->transform(function ($product) use ($favoritedProductIds) {
      $product->is_favorited = in_array($product->id, $favoritedProductIds);
      return $product;
    });
        
    $isAdmin = Auth::check() && Auth::user()->role === User::ROLE_ADMIN;

    return view('user.index', compact('products', 'isAdmin'));
  }

  public function show($product_id) {
    $product = Product::findOrFail($product_id);

    $isFavorited = false;

    if (Auth::check()) {
      $isFavorited = Favorite::where('user_id', Auth::id())
      ->where('product_id', $product->id)
      ->exists();
    }

    return view('user.products.show', compact('product', 'isFavorited'));
  }
}