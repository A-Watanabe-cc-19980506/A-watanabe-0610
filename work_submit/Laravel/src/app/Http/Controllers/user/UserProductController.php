<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserProductController extends Controller
{
    // TOP画面
    public function top()
    {
        $products = Product::all();
        $user = [];
        $favorites = [];
        $categories = Category::all();

        if(Auth::check()){
            $user = Auth::user()->id;
            $favorites = Favorite::where('user_id', $user)->get();
        }
        
        if ($products->isEmpty()) {
            $products = [];
        }

        return view('user/top', compact('products', 'favorites', 'categories'));
    }

    // 商品詳細画面
    public function detail(Request $request,$id)
    {
        $product = DB::table('products')->find($id);
        $user = [];
        $favorite = '';

        if (Auth::check()) {
            $user = Auth::user()->id;
            $favorite = Favorite::where('user_id', $user)->where('product_id', $product->id)->get();
        }

        if(!$favorite->isEmpty()){
            $favorite = 'fav_on';
        }

        return view('user/product/detail', compact('product','favorite'));
    }

    // お気に入り登録・削除
    public function favorite(Request $request)
    {
        $productId = $request->input('product_id');
        $userId = auth()->id();
        $already_liked = Favorite::where('user_id', $userId)->where('product_id', $productId)->first();

        if(!$already_liked){
            $favorite = new Favorite();
            $favorite->user_id = $userId;
            $favorite->product_id = $productId;
            $favorite->save();
        }else{
            Favorite::where('product_id', $productId)->where('user_id', $userId)->delete();
        }

        return response()->json(['success' => true], 200);
    }

    // カテゴリ詳細画面
    public function category($id) 
    {
        $category = Category::find($id);
        $products = Product::where('category_id',$category->id)->get();

        return view('user/product/category', compact('category','products'));
    }
}
