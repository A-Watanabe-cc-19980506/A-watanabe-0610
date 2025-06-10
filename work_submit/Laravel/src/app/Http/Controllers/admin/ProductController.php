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
  // 商品一覧表示
  public function index()
  {
    $products = Product::all();
    return view('admin.products.index', compact('products'));
  }

  // 商品作成フォーム表示
  public function create()
  {
    return view('admin.products.create');
  }

  // 商品保存
  public function store(RegistProductRequest $request)
  {
    DB::table('products')->insert([
      'category_id' => $request->input('category_id'),
      'name' => $request->input('name'),
      'price' => $request->input('price'),
      'image_path' => $request->file('image_path')->store('img', 'public')
    ]);
    return redirect()->route('admin.products.index');
  }

  // 商品詳細表示
  public function show($id)
  {
    $product = Product::find($id);
    return view('admin.products.show', compact('product'));
  }


  // 商品更新
  public function update(RegistProductRequest $request, $id)
  {
    DB::table('products')
      ->where('id', $id)
      ->update(['name' => $request->input('name'), 'price' => $request->input('price')]);
    return redirect()->route('admin.products.index');
  }

  // 商品削除
  public function destroy($id)
  {
    $product = Product::find($id);
    $product->delete();
    return redirect()->route('admin.products.index');
  }
}

