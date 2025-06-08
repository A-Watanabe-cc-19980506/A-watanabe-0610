<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Notice;

class HomeController extends Controller
{
    public function detail($id) {
        $notice = Notice::find($id);
        return view('admin.notice.detail', compact('notice'));
    }
    public function index()
    {
        $categories = Category::all();
        $products = Product::all();
        $notices = \App\Models\Notice::orderBy('created_at', 'desc')->get();

        if (auth()->check() && auth()->user()->is_admin) {
        return view('admin.home', compact('categories', 'products', 'notices'));
        } else {
        return view('home', compact('categories', 'notices', 'products'));
        }
    }
}