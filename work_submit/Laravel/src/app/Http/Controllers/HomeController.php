<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< Updated upstream
=======
use App\Models\Category;
use App\Models\Product;
use App\Models\Notice;
>>>>>>> Stashed changes

class HomeController extends Controller
{
     public function detail($id) {
        $notice = Notice::find($id);
        return view('admin.notice.detail', compact('notice'));
    }
    public function index()
    {
<<<<<<< Updated upstream
        return view('home');
=======
        $categories = Category::all();
        $products = Product::all();
        $notices = \App\Models\Notice::orderBy('created_at', 'desc')->get();

        if (auth()->check() && auth()->user()->is_admin) {
        return view('admin.home', compact('categories', 'products', 'notices'));
        } else {
        return view('home', compact('categories', 'notices'));
        }
>>>>>>> Stashed changes
    }
   
}
