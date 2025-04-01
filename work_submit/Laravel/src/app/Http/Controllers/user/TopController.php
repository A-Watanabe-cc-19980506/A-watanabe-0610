<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TopController extends Controller
{
    public function top()
    {
        $products = Product::all();
        foreach ($products as $key => $value) {
            $products[$key]['price'] = $value['price'] * 1.10;
        }

        $categories = Category::all();

        $profile = Auth::user();
        if (!is_null($profile)) {
            $favorites = Favorite::all();
            $favoriteId = Favorite::where('user_id', $profile['id'])->get();
            $productsFavorite = DB::table('products')
                ->join('favorites', 'products.id', '=', 'favorites.product_id')
                ->where('favorites.user_id', '=', "$profile->id")->get();
            $productsFavorite;

            foreach ($productsFavorite as $key => $value) {
                $value->price *= 1.10;
            }
            return view('user.top', compact('products', 'categories', 'productsFavorite'));
        } else {
            return view('user.top', compact('products', 'categories'));
        }
    }


    public function auth(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return view('user.top');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ]);
    }
}
