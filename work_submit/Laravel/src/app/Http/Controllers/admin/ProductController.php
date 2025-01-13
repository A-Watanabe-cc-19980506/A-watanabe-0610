<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;

class ProductController extends Controller
{
  // 商品登録画面を表示する
  public function add(){
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  // 商品登録処理
  public function store(RegistProductRequest $request) {
    $validatedData = $request->validated();

    $file = $request->file('image_path'); 
    $path = $file->store('public/img/products');
    $storagePath = str_replace('public/', 'storage/', $path); 

    Product::create([
      'name' => $validatedData['name'],
      'price' => $validatedData['price'],
      'image_path' => $storagePath,
      'category_id' => $validatedData['category_id'],
    ]);

    return redirect()->route('admin.product.list');
  }

  // 商品一覧を表示する
  public function list() {
    $products = Product::all();
    return view('admin.product.list')->with(compact('products'));
  }

  // 商品詳細を表示する
  public function show(string $productId) {
    $product = Product::with('category')->findOrFail($productId);
    return view('admin.product.show', compact('product'));
  }

  // 商品更新処理
  public function update(string $productId, RegistProductRequest $request) {
    $validatedData = $request->validated();
    $product = Product::findOrFail($productId);

    $product->update([
      'name' => $validatedData['name'],
      'price' => $validatedData['price'],
    ]);

    return redirect()->route('admin.product.list');
  }

  // 商品削除処理
  public function delete(string $productId) {
    $product = Product::findOrFail($productId);
    $product->delete();
    return redirect()->route('admin.product.list'); 
  }
}