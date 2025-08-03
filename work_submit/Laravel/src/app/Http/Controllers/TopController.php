<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category; 

class TopController extends Controller
{
  public function top()
  {
    $user = Auth::user();
    $products = Product::all(); // 商品取得
    $categories = Category::all();

        if ($user && $user->role === \App\Models\User::ROLE_ADMIN) {
            return view('top'); // 管理者用のトップページ
        }
    return view('top', compact('products', 'categories'));
  }
  
}