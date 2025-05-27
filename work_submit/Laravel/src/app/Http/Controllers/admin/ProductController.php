<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistProductRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
  public function add(RegistProductRequest $request)
  {
    return view('admin.product.add');
  }
  public function add_table(RegistProductRequest $request)
  {
    DB::table('products')->insert([
      'category_id' => $request->input('category_id'),
      'name' => $request->input('name'),
      'price' => $request->input('price'),
      'image_path' => $request->file('image_path')->store('img', 'public'),
    ]);
    return redirect()->route('admin.product.list');
  }
  public function list()
  {
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
}
