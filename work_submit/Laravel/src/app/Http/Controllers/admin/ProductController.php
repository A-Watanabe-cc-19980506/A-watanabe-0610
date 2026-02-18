<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductsRequest;


class ProductController extends Controller
{
  // 商品登録画面
  public function create()
  {
    // categoryテーブルの id => category名 の配列を取得
    $categories = Category::pluck('category', 'id');
    return view('admin.product.create',compact('categories'));
  }

  // 商品登録処理
  public function store(ProductsRequest $request)
  {
    // 画像保存
    $img = $request->file('image_path')->store('products', 'public');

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
  public function index()
  {
    // カテゴリ情報取得
    $products = Product::with('category')->get();
    return view ('admin.product.index',compact('products'));
  }

  // 削除
  public function destroy($id)
  {
    $product = Product::findOrFail($id);  // 取得
    $product->delete();  //削除

    return redirect()->route('admin.products.index');
  }

  public function show($id)
  {
    $product = Product::find($id);
    $categories = Category::pluck('category', 'id');
    
    return view('admin.product.show',compact('product', 'categories'));
  }

  //更新
  public function update(Request $request, Product $product)
  {
    $product->name = $request->name;
    $product->price = $request->price;
    $product->save();

    return redirect()->route('admin.products.index');
  }

}
