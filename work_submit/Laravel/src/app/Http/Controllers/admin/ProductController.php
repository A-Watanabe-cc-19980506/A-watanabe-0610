<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
  // 商品一覧
  public function index()
  {
    $products = Product::with('category')->get();
    return view('admin.product.index', compact('products'));
  }

  // 商品登録画面
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  // 商品登録処理
  public function store(StoreProductRequest $request)
  {
    $path = $request->file('image')->store('products', 'public');

    Product::create([
      'name' => $request->name,
      'price' => $request->price,
      'category_id' => $request->category_id,
      'image_path' => $path,
      'description' => $request->description,
    ]);

    return redirect()->route('admin.product.index')
      ->with('success', '商品を登録しました');
  }

  // 編集画面表示
  public function edit($id)
  {
    $product = Product::findOrFail($id);
    $categories = Category::all();
    return view('admin.product.edit', compact('product', 'categories'));
  }

  // 更新処理
  public function update(UpdateProductRequest $request, $id)
  {
    $product = Product::findOrFail($id);

    $product->update([
      'name' => $request->name,
      'price' => $request->price,
      'category_id' => $request->category_id,
      'description' => $request->description,
    ]);

    return redirect()->route('admin.product.index')
      ->with('success', '更新しました');
  }

  // 削除機能
  public function destroy($id)
  {
    $product = Product::findOrFail($id);
    $product->delete();
    return redirect()->route('admin.product.index')
      ->with('success', '商品を削除しました');
  }
}
