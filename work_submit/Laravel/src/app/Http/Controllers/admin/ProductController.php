<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
  public function add(){
    // $categories = Category::all()->toArray();
    return view('admin.product.create', compact('categories'));
  }

public function index(){
    $products = Product::with('category')->get();
    return view('admin.product.index', compact('products'));
  }
}
