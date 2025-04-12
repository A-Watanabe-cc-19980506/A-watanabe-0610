<?php

namespace App\Http\Controllers\work;


use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class ItemController extends Controller
{
    public function index(Request $request){
        $user = Auth::user();
        $favorites = Favorite::find('user_id');
        $categories = Category::all();
        if($request->isMethod('get')){
            $products = Product::all();
            $favorites = [];
            if($user){
                $favorites = $user->favorites()->get();
            }

            return view('work.index', compact('user', 'products', 'favorites', 'categories'));
        }
    }

    public function detail($id){
        $user = Auth::user();
        $product = Product::with('category')->findOrFail($id);
        
        return view('work.detail', compact('user', 'product'));
    }

    public function favorites(Request $request){
        $user= Auth::user();
        $productId = $request->input('product_id');

        $isFavorited = $user->favorites()->where('product_id', $productId)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($productId);
        } else {
            $user->favorites()->attach($productId);
        }

        return response()->json(['favorited' => !$isFavorited]);
    }

    public function category($id){
        $user= Auth::user();
        $products = Product::where('category_id', $id)->get();
        $category = Category::findOrFail($id);
        return view('work.category', compact('user', 'products', 'category'));
    }
}
