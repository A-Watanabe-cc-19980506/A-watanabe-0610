<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function home() {
    return view('product.home');
  }
  public function add() {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }
  public function list() {
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
  public function show($id)
  {
    $product = Product::findOrFail($id);
    return view('product.show', compact('product'));
  }

}
