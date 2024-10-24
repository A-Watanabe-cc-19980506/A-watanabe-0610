<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product; 
use App\Models\Category;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add(){
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

  public function store(RegistProductRequest $request){
    $image = $request->file('image_path');
    $data = $image->store('images', 'public');
    $data_path = 'images/' . basename($data);
    $product = new Product;
    $product->category_id = $request->input('category_id');
    $product->name = $request->input('name');
    $product->price = $request->input('price');
    $product->image_path = $data_path;
    $product->save();
    return redirect()->route('admin.product.list');
  }
  public function list(){
    $product_list = Product::all();

    return view('admin.product.list',compact('product_list'));
  }
  public function detail($id) {
    $product = Product::with('category')->findOrFail($id);
    return view('admin.product.detail', compact('product'));
}


  public function update(UpdateProductRequest $request,$id){
    $product = Product::find($id);

    $product->name = $request->input('name');
    $product->price = $request->input('price');

    $product->save();

    return redirect()->route('admin.product.list');
  }
  public function delete($id){
    $product = Product::find($id);
    $product->delete();

    return redirect()->route('admin.product.list');
  }
}
