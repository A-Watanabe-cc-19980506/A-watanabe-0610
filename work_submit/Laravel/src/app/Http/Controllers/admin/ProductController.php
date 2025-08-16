<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;

class ProductController extends Controller
{
  public function create(){
    $categories = Category::all()->toArray();
    return view('admin.product.create', compact('categories'));
  }

  public function index(){
    $products = Product::with('category')->get();
    return view('admin.product.index', compact('products'));
  }

  public function store(StoreProductRequest $request){
      $validated = $request->validated();
      if ($request->hasFile('image_path')) {
          $validated['image_path'] = $request->file('image_path')->store('products', 'public');
      }
      Product::create($validated);
      return redirect()->route('admin.products.index')->with('success', '商品を登録しました');
  }

  public function show($id){
      $product = Product::with('category')->findOrFail($id);
      return view('admin.product.show', compact('product'));
  }

  public function destroy($id){
      $product = Product::findOrFail($id);
      $product->delete();
      return redirect()->route('admin.products.index')->with('success', '商品を削除しました');
  }

  public function update(UpdateProductRequest $request, $id){
      $product = Product::findOrFail($id);
      $validated = $request->validated();
      if ($request->hasFile('image_path')) {
          $validated['image_path'] = $request->file('image_path')->store('products', 'public');
      }
      $product->update($validated);
      return redirect()->route('admin.products.index')->with('success', '商品を更新しました');
  }
}
