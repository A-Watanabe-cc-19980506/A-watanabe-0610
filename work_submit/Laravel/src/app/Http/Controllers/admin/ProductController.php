<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  //商品登録リスト
  public function index()
  {
    $products = Product::with('category')->get();
    return view('admin.product.table', compact('products'));
  }
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));

  }
  public function store(ProductRequest $request)
  {
    $data = $request->validated();

    if ($request->hasFile('image')) {
      $image = $request->file('image');
      $filename = time() . '.' . $image->getClientOriginalExtension();
      $image->move(public_path('img/product'), $filename);
      // DBに保存するのはファイル名だけ
      $data['image_path'] = $filename;
    }

    Product::create($data);

    return redirect()->route('admin.product.index');
  }
  //商品詳細表示
  public function show(Product $product)
  {
    $product->load('category');
    return view('admin.product.detail', compact('product'));
  }
  //商品詳細更新
  public function update(UpdateProductRequest $request, Product $product)
  {
    $data = $request->validated();
    if ($request->hasFile('image')) {
      $image = $request->file('image');
      $filename = time() . '.' . $image->getClientOriginalExtension();
      $image->move(public_path('img/product'), $filename);
      //DBに画像パスを保存
      $data['image_path'] = $filename;
    }
    $product->update($data);
    return redirect()->route('admin.product.index');
  }
  //商品削除
  public function destroy(Product $product)
  {
    $product->delete();
    // 削除後、トップ（商品一覧）へリダイレクト（302）
    return redirect()->route('admin.product.index');
  }
}