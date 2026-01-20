<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $products = Product::all();
        $categories = Category::all();

        $favorites = $user
            ? Favorite::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->pluck('product')
            : collect([]);

        return view('user.dashboard', compact('products', 'favorites', 'categories'));
    }
}
