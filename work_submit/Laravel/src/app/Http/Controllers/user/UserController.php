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
  // ユーザーのトップページを表示する
  public function top()
  {
    $products = Product::all(); // すべての商品を取得
    $categories = Category::all(); // すべてのカテゴリーを取得
    $favorites = Auth::check() ? Favorite::where('user_id', Auth::user()->id)->get() : collect(); // ログインしている場合はお気に入りを取得
    return view('user.top', ['products' => $products, 'categories' => $categories, 'favorites'=> $favorites]); // ビューにデータを渡して表示
  }
  
  // 商品詳細ページを表示する
  public function showProductDetail($id)
  {
    $product = Product::find($id); // 指定された商品を取得
    if(is_null(($product))){
      // 商品が存在しない場合はトップページにリダイレクト
      return redirect(route('user.top'));
    }
    return view('user.product.detail', ['product' => $product]); // ビューにデータを渡して表示
  }
  
  // お知らせ一覧ページを表示する
  public function list()
  {
    $datetime = new Carbon('now');
    $notifications = Notification::where('start_at', '<=', $datetime)
                                  ->where('end_at', '>=', $datetime)
                                  ->orderBy('end_at', 'desc')
                                  ->get(); // 現在の日時を基準に有効なお知らせを取得
    return view('user.notification.list', ['notifications' => $notifications]); // ビューにデータを渡して表示
  }
  
  // お知らせ詳細ページを表示する
  public function showNotificationDetail($id)
  {
    $notification = Notification::find($id); // 指定されたお知らせを取得
    if(is_null(($notification))){
      // お知らせが存在しない場合は一覧ページにリダイレクト
      return redirect(route('user.notification.list'));
    }
    return view('user.notification.detail', ['notification' => $notification]); // ビューにデータを渡して表示
  }
  
  // カテゴリーごとの商品一覧ページを表示する
// カテゴリーごとの商品一覧ページを表示する
public function category($request)
{
  $products = Product::where('category_id', $request)->get(); // 指定されたカテゴリーの商品を取得
  $category = Category::find($request); // 指定されたカテゴリーの名前を取得
  if ($products->isEmpty()) {
    $categoryName = $category ? $category->category : '';
    return view('user.product.category', ['products' => [], 'categoryName' => $categoryName]); // 商品がない場合
  }
  return view('user.product.category', ['products' => $products, 'categoryName' => $category->category]); // 商品がある場合
}

  
  // ユーザーがお気に入り登録した商品の一覧を表示する
  public function favorites()
  {
    return $this->hasMany('App\Models\Favorite');
  }
}
