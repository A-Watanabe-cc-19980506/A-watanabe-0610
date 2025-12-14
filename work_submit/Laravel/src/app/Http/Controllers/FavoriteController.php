<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function store($product_id)
    {
        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product_id,
        ]);

        return response()->json(['status' => 'added']);
    }

    public function destroy($product_id)
    {
        Favorite::where('user_id', auth()->id())
                ->where('product_id', $product_id)
                ->delete();

        return response()->json(['status' => 'removed']);
    }

    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
                             ->with('product') 
                             ->get();

        return view('favorites.index', compact('favorites'));
    }
}