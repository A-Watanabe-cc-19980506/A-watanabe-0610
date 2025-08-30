<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function dashboard()
    {
        $products = Product::with('category')->orderBy('created_at', 'desc')->get();
        $categories = Category::orderBy('id')->get();
        return view('user.dashboard', compact('products', 'categories'));
    }

    public function ajaxProducts()
    {
        $products = Product::with('category')->latest()->get();
        return view('user.partials._product_grid', compact('products'));
    }

    public function ajaxFavorites()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $favorites = $user->favorites()->with('category')->latest('favorites.created_at')->get();
        return view('user.partials._product_grid', ['products' => $favorites]);
    }

    public function ajaxCategories()
    {
        $categories = Category::orderBy('id')->get();
        return view('user.partials._category_grid', compact('categories'));
    }
}
