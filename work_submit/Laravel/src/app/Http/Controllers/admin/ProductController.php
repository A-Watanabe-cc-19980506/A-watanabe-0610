<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;

class ProductController extends Controller
{
    //商品登録画面
  public function add()
  {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }
    public function store(RegistProductRequest $request)
  {
    $products = new Product();
    $products->category_id = $request->category_id;
    $products->name = $request->name;
    $products->price = $request->price;
    //画像をpublic/product_imageに保存
    $picture = $request->file('image_path')->store('public/product_image/');
    $products->image_path = basename($picture);
    $products->save();
    return redirect()->route('admin.product.list');
  }



  // ここから
  public function list()
  {
    $products = Product::all();
    return view('admin.product.list',['products' => $products]);
  }

  // 商品詳細

  
  public function showDetail($id)
  {
      $product = Product::find($id);
      if(is_null(($product))){
        return redirect(route('admin.product.list'));
      }
      return view('admin.product.detail', ['product' => $product]);
  }
  // 商品データ更新
  public function update(RegistProductRequest $request)
  {
      $product = Product::find($request->id);
      if ($product) {
          $product->update([
              "name" => $request->name,
              "price" => $request->price,
          ]);
      }
      return redirect()->route('admin.product.list');
  }
  // 商品登録データ削除
  public function delete($id)
  {
    Product::destroy($id);
    return redirect(route('admin.product.list'));

      if(empty(($id))){
        return redirect(route('admin.product.list'));
      }
  }
}
