<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
  // ユーザートップ画面を表示し、全商品の情報、カテゴリー、ユーザーのお気に入り情報を取得
  public function top()
  {
    $products = Product::all();
    $categories = Category::all();
    $favorites = Auth::check() ? Favorite::where('user_id', Auth::user()->id)->get() : collect(); 
    return view('user.top', compact('products', 'categories', 'favorites'));
  }

  // 商品詳細画面を表示し、指定された商品が存在するか確認・取得
  public function showProductDetail($id)
  {
    $product = Product::find($id);
    if (is_null($product)) {
      return redirect()->route('user.top');
    }
    return view('user.product.detail', compact('product'));
  }

  // お知らせ一覧画面を表示し、現在の日時に基づいて有効なお知らせを取得
  public function list()
  {
    $datetime = new Carbon('now');
    $notifications = Notification::where('start_at', '<=', $datetime)
      ->where('end_at', '>=', $datetime)
      ->orderBy('end_at', 'desc')
      ->get();
    return view('user.notification.list', compact('notifications'));
  }

  // お知らせ詳細画面を表示し、指定されたお知らせが存在するか確認・取得
  public function showNotificationDetail($id)
  {
    $notification = Notification::find($id);
    if (is_null($notification)) {
      return redirect()->route('user.notification.list');
    }
    return view('user.notification.detail', compact('notification'));
  }

  // 指定されたカテゴリーの商品一覧画面を表示
  public function category($id)
  {
    $products = Product::where('category_id', $id)->get();
    $category = Category::find($id);
    $categoryName = $category ? $category->category : '';

    return view('user.product.category', compact('products', 'categoryName'));
  }
}
