<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
  public function index()
  {
    $products = Product::with('category')->orderByDesc('id')->get();
    $categories = Category::orderBy('id')->get(['id','category']);
    $favoriteIds = [];
    if (Auth::check()) {
      /** @var \App\Models\User $user */
      $user = Auth::user();
      $favoriteIds = $user->favorites()->pluck('products.id')->toArray();
    }
    return view('auth.dashboard', compact('products','categories','favoriteIds'));
  }
}
