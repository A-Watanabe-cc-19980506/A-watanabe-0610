<?php

namespace App\Http\Controllers\top;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
  public function showIndex()
  {
    $products = Product::all();
    $favorites = Favorite::where('user_id', Auth::id())->get();
    $favorited_products = Product::whereIn('id', $favorites->pluck('product_id'))->get();
    $categories = Category::all();

    return view('laravel.index', ['products' => $products, 'favorited_products' => $favorited_products, 'categories' => $categories]);
  }


  public function detail($product_id)
  {
    $product = Product::find($product_id);
    $favorite = Favorite::where('user_id', Auth::id())->where('product_id', $product_id)->get();

    return view('laravel.product.detail', ['product' => $product, 'favorite' => $favorite]);
  }


  public function favorite(Request $request)
  {
    $user_id = Auth::id();
    $product_id = $request->product_id;
    $alreadyFavorite = Favorite::where('user_id', Auth::id())->where('product_id', $product_id)->first();
    if (!$alreadyFavorite) {
      $favorite = new Favorite();
      $favorite->user_id = $user_id;
      $favorite->product_id = $product_id;
      $favorite->save();
    } else {
      Favorite::where('user_id', $user_id)->where('product_id', $product_id)->delete();
    }
  }


  public function showProductsByCategory($category_id)
  {
    $products = Product::where('category_id', $category_id)->get();
    $category = Category::find($category_id);

    return view('laravel.product.category', ['id' => $category_id, 'products' => $products, 'category' => $category]);
  }
}
