<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  // public function add(){
  //   // $categories = Category::all()->toArray();
  //   // return view('admin.product.add', compact('categories'));
  //   return view('admin.product.add');
  // }

  // 商品登録画面
  public function create(){
    $categories = Category::all(); //カテゴリー情報取得
    return view('admin.product.create',compact('categories'));
  }

  // 商品登録処理
  public function store(RegistProductRequest $request){
    $img = $request->file('imge'); //画像ファイルの取得
    $request->file('imge')->store('public',$img);

    // 商品をDBに保存
    Product::create([
      'name' => $request->name,
      'category_id' => $request->category_id,
      'price' => $request->price,
      'image_path' => $img,
    ]);

    // 一覧へ
    return redirect()->route('admin.products.index');
  }

  // 商品一覧
  // public function index(){

  // }
}
