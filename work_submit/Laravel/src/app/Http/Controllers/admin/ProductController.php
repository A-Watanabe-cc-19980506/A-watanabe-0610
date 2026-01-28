<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));

  }

  public function store(Request $request)
  {
    // バリデーション
    $validated = $request->validate([
      'name' => 'required',
      'category_id' => 'required',
      'price' => 'required',
      'image_path' => 'required',
    ]);

    // DB保存処理
    Product::create([
      'name' => $validated['name'],
      'category_id' => $validated['category_id'],
      'price' => $validated['price'],
      'image_path' => $validated['image_path'],
    ]);
    // 登録後リダイレクト（302）
    return redirect('admin/product');
  }

  //商品登録リスト
  public function index()
  {
    $products = Product::with('category')->get();

    return view('admin.product.table', compact('products'));
  }

  //商品詳細表示
  public function show(Product $product)
  {
    return view('admin.product.detail', compact('product'));
  }

  //商品詳細更新
  public function update(Product $productModel, Request $product)
  {
    $productModel->update([
      'name' => $product->name,
      'price' => $product->price,
    ]);

    return redirect('admin/product');

  }

  //商品削除
  public function destroy(Product $product)
  {
    $product->delete();

    // 削除後、トップ（商品一覧）へリダイレクト（302）
    return redirect('/admin/product');
  }

}