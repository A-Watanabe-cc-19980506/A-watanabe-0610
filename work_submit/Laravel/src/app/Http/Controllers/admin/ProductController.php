<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductAddRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;

class ProductController extends Controller
{
  public function showAdd()
  {
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
    return view('admin.product.add');
  }

  public function add(ProductAddRequest $request)
  {
    $product = new Product;

    $img = $request->file('image_path');
    $path = $img->store('img', 'public');


    $product->name = $request->name;
    $product->price = $request->price;
    $product->image_path = $path;
    $product->category_id = $request->category_id;
    $product->save();;

    return redirect()->route('admin.showProductIndex');
  }

  public function index()
  {
    $products = Product::with('category')->get();

    return view('admin.product.index', ['products' => $products]);
  }

  public function destroy($id)
  {
    $product = Product::find($id);

    $product->delete();

    return redirect()->route('admin.showProductIndex');
  }
  public function detail($id)
  {
    $product = Product::find($id);


    return view('admin.product.detail', ['product' => $product]);
  }

  public function update(ProductUpdateRequest $request)
  {
    $product = Product::find($request->id);
    $product->update([
      "name" => $request->name,
      "price" => $request->price
    ]);

    return redirect()->route('admin.showProductIndex');
  }
}
