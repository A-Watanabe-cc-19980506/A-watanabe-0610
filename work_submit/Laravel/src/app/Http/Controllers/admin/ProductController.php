<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }
  
  public function all(){
    // 商品一覧を取得
    return view('admin.product.all');
  }
  public function newsAdd(){
    // ニュース登録画面を表示
    return view('admin.product.newsAdd');
  }
  public function newsAll(){
    //ニュース一覧を表示
    return view('admin.product.newsAll');
  }

}
