<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Notification;

class HomeController extends Controller
{
    public function show($id) {
        $notification = Notification::find($id);
        return view('admin.notifications.show', compact('notification'));
    }
    public function index()
    {
        $categories = Category::all();
        $products = Product::all();
        $notifications = \App\Models\Notification::orderBy('created_at', 'desc')->get();

        if (auth()->check() && auth()->user()->is_admin) {
        return view('admin.home', compact('categories', 'products', 'notifications'));
        } else {
        return view('home', compact('categories', 'notifications', 'products'));
        }
    }
}