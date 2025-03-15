<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Product;
use App\Models\Favorite;
use Carbon\Carbon;


class ProductController extends Controller
{
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  public function store(RegistProductRequest $request)
  {
    $request->validate([
      'category_id' => 'required|exists:categories,id',
      'name' => 'required|string|max:255',
      'price' => 'required|numeric',
      'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $imagePath = $request->file('image_path')->store('public/images');
    $product = Product::create([
      'category_id' => $request->category_id,
      'name' => $request->name,
      'price' => $request->price * 1.10,
      'image_path' => $imagePath,
    ]);
    return redirect()->route('admin.product.product');
  }

  public function product()
  {
    $products = Product::all();
    return view('admin.product.product', compact('products'));
  }

  public function productDetail($id)
  {
    $products = Product::find($id);
    return view('admin.product.detail', compact('id', 'products'));
  }

  public function productUpdate(Request $request, $id)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'price' => 'required|numeric',
    ]);
    // 通知データを取得
    $products = Product::find($id);
    // 更新処理
    $products->update($validated);
    // 更新成功後、詳細ページにリダイレクト
    return redirect()->route('admin.product.product', $id);
  }

  public function destroy(Request $request)
  {
    // リクエストからIDを取得
    $id = $request->input('id');

    // 指定されたIDの商品のみ削除
    $product = Product::find($id);

    if ($product) {
      $product->delete(); // ソフトデリート
      return redirect()->route('admin.product.product');
    }

    return redirect()->route('admin.product.product');
  }

  public function createNotification()
  {
    return view('admin.product.notification.add');
  }

  public function Storenotification(RegistNotificationRequest $request)
  {
    $notifications = Notification::create([
      'title' => $request->title,
      'text' => $request->text,
      'start_at' => $request->start_at,
      'end_at' => $request->end_at,
    ]);
    return redirect()->route('admin.product.notification.index');
  }

  public function notification()
  {
    $notifications = Notification::latest('start_at')->get();

    return view('admin.product.notification.index', compact('notifications'));
  }

  public function notificationDetail($id)
  {
    $notifications = Notification::find($id);
    return view('admin.product.notification.detail', compact('id', 'notifications'));
  }


  public function notificationUpdate(RegistNotificationRequest $request, $id)
  {
    // バリデーション
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'text' => 'required|string|max:255',
      'start_at' => 'required|date_format:Y-m-d',
      'end_at' => 'required|date_format:Y-m-d|after:start_at',
    ]);
    // 通知データを取得
    $notification = Notification::find($id);
    // 更新処理
    $notification->update($validated);
    // 更新成功後、詳細ページにリダイレクト
    return redirect()->route('admin.product.notification.index', $id);
  }

  public function destroyNotification(Request $request)
  {
    // リクエストからIDを取得
    $id = $request->input('id');

    // 指定されたIDの商品のみ削除
    $notifications = Notification::find($id);

    if ($notifications) {
      $notifications->delete(); // ソフトデリート
      return redirect()->route('admin.product.notification.index');
    }
  }

  public function ProductInfo($id)
  {
    $user_id = Auth::id();
    $products = Product::findOrFail($id);
    $existingFavorite = Favorite::where('product_id', $id)
      ->where('user_id', $user_id)
      ->exists();

    return view('productinfo', compact('products', 'existingFavorite'))->with('product_id', $id);
  }

  public function fashion()
  {
    $ProductFashion = Product::where('category_id', 1)->get();
    return view('category.fashion', compact('ProductFashion'));
  }

  public function hobby()
  {
    $ProductHobby = Product::where('category_id', 2)->get();
    return view('category.hobby', compact('ProductHobby'));
  }

  public function book()
  {
    $ProductBook = Product::where('category_id', 3)->get();
    return view('category.books', compact('ProductBook'));
  }

  public function information()
  {
    $notifications = Notification::where('start_at', '<', Carbon::today())
      ->get();

    return view('information', compact('notifications'));
  }

  public function informationDetail($id)
  {
    $notifications = Notification::findOrFail($id);


    return view('information_detail', compact('id', 'notifications'));
  }
}
