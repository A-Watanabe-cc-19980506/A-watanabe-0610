<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
// 登録画面の表示
  public function see(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }
// 登録処理
   public function add(ProductRequest $request)
    {
    $validated = $request->validated();
// データベースに登録
    Product::create($validated);

    return redirect()->route('admin.index');
    }

public function product_post(ProductRequest $request)
  {
    $validated = $request->validated();


     // 画像ファイルの保存処理
    if ($request->hasFile('image_path')) {
        $image = $request->file('image_path');
        $path = $image->store('public/products');
        $validated['image_path'] = str_replace('public/', 'storage/', $path);
    }
    // 商品データの登録
    Product::create($validated);

    // 登録後は管理画面トップや商品一覧へリダイレクト
    return redirect()->route('admin.product');
  }

  public function product(){
    return view('admin.product');
  }
}
