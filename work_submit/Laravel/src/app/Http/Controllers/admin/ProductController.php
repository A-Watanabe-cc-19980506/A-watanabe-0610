<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
  // 商品登録画面を表示
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  // 商品を新規登録し、一覧画面にリダイレクト
  public function store(RegistProductRequest $request)
  {
    $product = new Product();
    $product->category_id = $request->category_id;
    $product->name = $request->name;
    $product->price = $request->price;
    $picture = $request->file('image_path')->store('public/product_image/');
    $product->image_path = basename($picture);
    $product->save();
    return redirect()->route('admin.product.list');
  }

  // 商品一覧画面を表示
  public function list()
  {
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }

  // 指定された商品詳細を表示
  public function showDetail($id)
  {
    $product = Product::find($id);
    if (is_null($product)) {
      return redirect()->route('admin.product.list');
    }
    return view('admin.product.detail', compact('product'));
  }

  // 商品データを更新し、一覧画面にリダイレクト
  public function update(UpdateProductRequest $request)
  {
    $product = Product::find($request->id);
    if (is_null($product)) {
      return redirect()->route('admin.product.list');
    }

    $product->update([
      "name" => $request->name,
      "price" => $request->price,
    ]);
    return redirect()->route('admin.product.list');
  }

  // 指定された商品を削除し、一覧画面にリダイレクト
  public function delete($id)
  {
    if (empty($id)) {
      return redirect()->route('admin.product.list');
    }
    Product::destroy($id);
    return redirect()->route('admin.product.list');
  }
}
