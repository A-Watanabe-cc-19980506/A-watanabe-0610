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
    $path = $request->file('image')->store('images', 'public');
    // DB保存処理
    Product::create([
      'name' => $request->name,
      'price' => $request->price,
      'image_path' => $path,
      'category_id' => $request->category_id,
    ]);
    // 登録後リダイレクト（302）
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
    $product->update($request->validated());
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