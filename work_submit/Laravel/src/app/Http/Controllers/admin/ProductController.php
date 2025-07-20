<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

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

public function store(Request $request){
    $product = new Product();
    $product->category = $request->category;
    $product->name = $request->name;
    $product->price = $request->price;
    $product->save();
    return redirect()->route('admin.products.index');
 }
}
