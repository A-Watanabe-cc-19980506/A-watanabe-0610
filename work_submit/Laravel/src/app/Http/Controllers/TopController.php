<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Notification;

class TopController extends Controller
{
  public function top()
  {
    $user = Auth::user();
    $products = Product::all(); // 商品取得
    $categories = Category::all();

    if ($user) {
         $favoriteIds = $user->favorites()->pluck('product_id')->toArray();
        $favorites = Product::whereIn('id', $favoriteIds)->get();
    } else {
        $favorites = collect();
    }

    $notifications = Notification::active()->get();

    return view('top', compact('notifications','products', 'categories', 'favorites'));
  }
  
}