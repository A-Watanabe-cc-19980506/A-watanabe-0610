<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class TopController extends Controller
{
    public function index(Request $request)
    {
        $Products = Product::all();
        $categories = Category::all();
        $favoriteProducts = collect(); // 初期化

        if (auth()->check()) {
            $favoriteProducts = Favorite::with('product')
                ->where('user_id', auth()->id())
                ->get()
                ->pluck('product') // Collection<Product>
                ->filter();
        }

        return view('user.index', [
            'products' => $Products,
            'favoriteProducts' => $favoriteProducts,
            'categories' => $categories
        ]);
    }

}