<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
use App\Models\Notification;
use Auth;
use Carbon\Carbon;

class TopController extends Controller
{
    //トップ画面表示
    public function top(){
        $products = Product::all();
        $categories = Category::all();
        $user_id = Auth::id();
        if(!is_null($user_id)){
            $favorites = User::find($user_id)->favoriteProducts()->get();
        }else{
            $favorites = null;
        }
        return view('user.top', compact('products','favorites','categories'));
    }
    
    //商品詳細画面表示
    public function productDetail($id){
        $product = Product::find($id);
        $user_id = Auth::id();
        $product_id = $id;
        $favorite = Favorite::where('user_id',$user_id)->where('product_id',$product_id)->first();
        return view('user.product.detail', compact('product','favorite'));
    }
 
    //商品カテゴリ画面表示
    public function productCategory($id){
        $category = Category::find($id);
        $products = Product::where('category_id', $id)->get();
        return view('user.product.category', compact('category','products'));
    }
    //お知らせ画面表示
    public function notification(){
        $today = Carbon::today();
        $notifications = Notification::where('start_at', '<=', $today)->where('end_at', '>=', $today)->get();
        return view('user.notification.list', compact('notifications'));
    }
    //お知らせ詳細画面表示
    public function notificationDetail($id){
        $notification = Notification::find($id);
        return view('user.notification.detail', compact('notification'));
    }
}