<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TopController extends Controller
{
  public function index()
  {
    $products = Product::all();
    $user_id = Auth::id();
    $favorited = Favorite::where('user_id', $user_id)->get();
    $favorited_products = Product::whereIn('id', $favorited->pluck('product_id'))->get();
    $categories = Category::all();

    return view('laravel.index', ['products' => $products, 'favorited_products' => $favorited_products, 'categories' => $categories]);
  }


  public function detail($product_id)
  {
    $product = Product::find($product_id);
    $user_id = Auth::id();
    $favorite = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->get();

    return view('laravel.product.detail', ['product' => $product, 'favorite' => $favorite]);
  }


  public function favorite(Request $request)
  {
    $user_id = Auth::id();
    $product_id = $request->product_id;
    $alreadyFavorite = Favorite::where('user_id', $user_id)->where('product_id', $product_id)->first();
    if (!$alreadyFavorite) {
      $favorite = new Favorite();
      $favorite->user_id = $user_id;
      $favorite->product_id = $product_id;
      $favorite->save();
    } else {
      Favorite::where('user_id', $user_id)->where('product_id', $product_id)->delete();
    }
  }


  public function showProductsByCategory($category_id)
  {
    $products = Product::where('category_id', $category_id)->get();
    $category = Category::find($category_id);

    return view('laravel.product.category', ['id' => $category_id, 'products' => $products, 'category' => $category]);
  }


  public function showNotificationIndex()
  {
    $notificationsList = Notification::orderByDesc('start_at')->orderBy('id')->get();
    $notifications = [];
    foreach ($notificationsList as $notification) {
      $notification_start_at = $notification->trimStartAt;
      $notification_end_at = $notification->trimEndAt;
      $now = Carbon::now()->format('Y/m/d');
      if ($now >= $notification_start_at && $now <= $notification_end_at) {
        array_push($notifications, $notification);
      }
    }

    return view('laravel.notification.list', ['notifications' => $notifications]);
  }

  
  public function showNotificationDetail($notification_id)
  {
    $notification = Notification::find($notification_id);

    return view('laravel.notification.detail', ['notification' => $notification]);
  }
}
