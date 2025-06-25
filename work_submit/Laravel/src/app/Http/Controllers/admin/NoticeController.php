<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
  public function add(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.notice.add');
  }

  public function list(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.notice.list');
  }
}