<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;

class ProductController extends Controller
{
  public function add(){
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }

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

  public function list() {
    return view('admin.product.list');
  }
}