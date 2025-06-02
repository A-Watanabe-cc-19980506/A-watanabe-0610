<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistProductRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Route;
use Illuminate\Support\Facades\Gate;
class ProductController extends Controller
{
  public function showproduct()
  {
    return view('admin.product.product');
  }
  public function storeproduct(RegistProductRequest $request)
  {
    DB::table('products')->insert([
      'category_id' => $request->input('category_id'),
      'name' => $request->input('name'),
      'price' => $request->input('price'),
      'image_path' => $request->file('image_path')->store('', 'public')
    ]);
    return redirect()->route('admin.product.list');
  }
  public function showproductlist()
  {
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
  public function product_detail($id)
  {
    $products = Product::find($id);
    return view('admin.product.detail', ['products' => $products]);
  }
  public function product_delete($id)
  {
    $products = Product::find($id);
    $products->delete();
    return redirect()->route(('admin.product.list'));
  }
  public function product_update(RegistProductRequest $request, $id)
  {
    DB::table('products')
      ->where('id', $id)
      ->update(['name' => $request->input('name'), 'price' => $request->input('price')]);
    return redirect()->route('admin.product.list');
  }
}

