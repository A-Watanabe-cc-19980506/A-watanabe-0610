<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {

  public function create() {
    // $categories = Category::all()->toArray();
    // return view('admin.product.create', compact('categories'));
    return view('admin.products.create');
  }

  public function index() {
    $products = Product::all();
    return view('admin.products.index', compact('products'));
  }

  public function store(StoreProductRequest $request) {
    $path = $request->file('image_path')->store('products', 'public');

    Product::create([
      'category_id' => $request->category_id,
      'name'        => $request->name,
      'price'       => $request->price,
      'image_path'  => $path,
    ]);

    return redirect()->route('admin.products.index');
  }

  public function destroy($id) {
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('admin.products.index');
  }

  public function edit($id) {
    $product = Product::findOrFail($id);

    return view('admin.products.edit', compact('product'));
  }

  public function update(UpdateProductRequest $request, $id) {
    $product = Product::findOrFail($id);

    $product->update([
      'name'  => $request->name,
      'price' => $request->price,
    ]);

    return redirect()->route('admin.products.index');
  }

}
