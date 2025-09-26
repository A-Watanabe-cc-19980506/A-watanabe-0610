<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products    = Product::with('category')->orderByDesc('id')->get();
        $categories  = Category::orderBy('id')->get(['id','category']);

        $favoriteIds = [];
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $favoriteIds = $user->favorites()->pluck('products.id')->toArray();
        }

        return view('front.products.index', compact('products','categories','favoriteIds'));
    }

    public function show(Product $product)
    {
        $product->load('category');

        $isFavorited = false;
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $isFavorited = $user->favorites()->where('products.id', $product->id)->exists();
        }

        return view('front.products.show', compact('product','isFavorited'));
    }
}
