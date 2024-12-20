<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class LaravelController extends Controller
{
    public function index(){
      $products = Product::all();
      $user_id = Auth::id();
      $favorites = Favorite::where('user_id',$user_id)->get();
      $favorites_prodcuts = Product::whereIn('id',$favorites->pluck('product_id'))->get();
      return view('laravel.index',['products'=>$products,'favorites_prodcuts'=>$favorites_prodcuts]);
    }

    public function detail($id){
      $product = Product::find($id);
      $user_id= Auth::id();
      $favorite =Favorite::where('user_id', $user_id)->where('product_id', $id)->get();
      return view('laravel.product.detail',['product' => $product,'favorite'=>$favorite]);
    }
    
    public function favorite(Request $request){
      $user_id = Auth::id();

      $product_id = $request->product_id;
      
      $alreadyFavorite = Favorite::where('user_id',$user_id)->where('product_id',$product_id)->first();

      if(!$alreadyFavorite){
        $favorite = new Favorite();
        $favorite->user_id = $user_id;
        $favorite->product_id = $product_id;
        $favorite->save();
      } else {
        Favorite::where('user_id',$user_id)->where('product_id',$product_id)->delete();
      }
    }

    public function showCategory($id){
      $category =Category::where('category_id', $id)->get();
      $products = Product::whereIn('category_id',$category->pluck('id'))->get();
      return view('laravel.product.category',['id'=>$id,'products'=>$products]);
    }

    public function showNotification(){
      $notificationsList = Notification::orderByDesc('start_at')->orderBy('id')->get();
      $notifications = [];
      foreach($notificationsList as $notification){
        $notification_start_at = Carbon::parse($notification->start_at)->format('Y/m/d');
        $notification_end_at = Carbon::parse($notification->end_at)->format('Y/m/d');
        $now = Carbon::now()->format('Y/m/d');
        if($now>=$notification_start_at && $now<=$notification_end_at){
          array_push($notifications,$notification);
        }
      }

      return view('laravel.notification.list',['notifications'=>$notifications]);
    }

    public function showNotificationDetail($id){
      $notification = Notification::find($id);

      return view('laravel.notification.detail',['notification'=>$notification]);
    }
}
