<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductDetailRequest;
use App\Models\Product;

class ProductController extends Controller
{
  public function showAdd(){
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }

  public function add(ProductRequest $request){
    $category = new Category;
    $product = new Product;

    $category->category_id = $request->category_id;
    $category->save();

    $img = $request->file('image_path');
    $path = $img->store('img','public');


    $product->name = $request->name;
    $product->price = $request->price;
    $product->image_path = $path;
    $product->category_id = $category->id;
    $product->save();

    $products = Product::with('category')->get();
    $category_name = [
      1 => 'ファッション',
      2 => 'ホビー',
      3 => '書籍'
    ];

    return redirect()->route('admin.showProductIndex');
  }

  public function showIndex(){
    $products = Product::with('category')->get();
    $category_name = [
      1 => 'ファッション',
      2 => 'ホビー',
      3 => '書籍'
    ];

    return view('admin.product.index',['products' => $products,'category_name'=>$category_name]);
  }

  public function destroy($id){
      $product = Product::find($id);

      $product->delete();

      return redirect()->route('admin.showProductIndex');

  }
  public function detail($id){
    $product = Product::find($id);
    $category_name = [
      1 => 'ファッション',
      2 => 'ホビー',
      3 => '書籍'
    ];

    return view('admin.product.detail',['product' => $product,'category_name'=>$category_name]);
  }

  public function update(ProductDetailRequest $request){
    $product = Product::find($request->id);
    $product->update([
      "name" => $request->name,
      "price" => $request->price
    ]);

    return redirect()->route('admin.showProductIndex');
  }
}


