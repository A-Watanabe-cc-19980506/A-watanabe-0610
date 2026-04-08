<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\RegistProductRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function create(){
    $categories = Category::all()->toArray();
    return view('admin.products.create', compact('categories'));
  }

  public function store(RegistProductRequest $request)
  {
    $data = $request->validated();

    if ($file = $request->file('image_path')) {
      $path = $file->store('public');
      $data['image_path'] = str_replace('public/', '', $path);
    }

    Product::create($data);

    return redirect('/admin/products');
  }

  public function __construct()
  {
    $this->product = new Product();
  }

  public function index()
  {
    $products = Product::with('category')->get();
    
    return view('admin.products.index', compact('products'));
  }

  public function edit(Product $product)
  {
    return view('admin.products.edit', compact('product'));
  }

  public function update(RegistProductRequest $request, Product $product)
  {
    $data = $request->validated();

    $product->name = $data['name'];
    $product->price = $data['price'];

    $product->name = $request->name;
    $product->price = $request->price;

    $product->save();

    return redirect()->route('admin.products.index');
  }

  public function destroy(Product $product)
  {
    $product->delete();

    return redirect()->route('admin.products.index');
  }



}
