<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
   public function index()
   {
    $products = Product::orderBy('created_at', 'asc')->get();
    $categories = Category::all();

    $favoriteProducts = Auth::check()
        ? Auth::user()->favoriteProducts()->get()
        : collect();

    return view('home.index', compact(
        'products',
        'categories',
        'favoriteProducts'
    ));
   }

    public function show(Product $product)
    {
        return view('products.show', compact('product', 'isFavorite'));
    }
    public function list()
    {
        $notifications = Notification::all();
         return view('home.notifications.list', compact('notifications'));
    }
    public function detail(Notification $notification)
    {
        return view('home.notifications.detail', compact('notification'));
    }

}
