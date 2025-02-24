<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Notification;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TopController extends Controller
{
    // ユーザー画面
    public function top()
    {
        $products = Product::all();
        $categories = Category::all();
        $userId = Auth::id();
        $favoriteList = Product::whereHas('favorites', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->get();
        return view('user.top', compact('products', 'categories', 'favoriteList'));
    }

    // 商品の詳細
    public function productDetail($id)
    {
        $product = Product::findOrFail($id);
        session(['product_id' => $product->id]);
        $userId = Auth::id();
        $favorites = Favorite::where('user_id', $userId)->pluck('product_id');
        return view('user.product.detail', compact('product', 'favorites'));
    }

    // カテゴリ別
    public function category($id)
    {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)->get();
        return view('user.product.category', compact('category', 'products'));
    }

    // お知らせ一覧
    public function notification()
    {
        $today = Carbon::today();
        $notifications = Notification::where('start_at', '<=', $today)->where('end_at', '>=', $today)->get();
        return view('user.notification.list', compact('notifications'));
    }

    // お知らせ詳細
    public function notificationDetail($id)
    {
        $notification = Notification::find($id);
        return view('user.notification.detail', compact('notification'));
    }
}
