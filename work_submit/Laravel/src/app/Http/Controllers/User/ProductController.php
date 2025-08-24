<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    public function show(Product $product)
    {
        $isFav = false;
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $isFav = $user
                ->favorites()
                ->whereKey($product->id)
                ->exists();
        }
        return view('user.product_detail', compact('product', 'isFav'));
    }

    public function category(Category $category)
    {
        $products = Product::where('category_id', $category->id)
            ->orderBy('id', 'desc')
            ->get();
        return view('user.product_category', compact('category', 'products'));
    }
}
