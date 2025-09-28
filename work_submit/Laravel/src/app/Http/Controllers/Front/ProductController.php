<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
  public function show(Product $product)
  {
    $product->load('category');
    $isFavorited = false;
    if (Auth::check()) {
      /** @var \App\Models\User $user */
      $user = Auth::user();
      $isFavorited = $user->favorites()->where('products.id', $product->id)->exists();
    }
    return view('front.products.show', compact('product', 'isFavorited'));
  }
}
