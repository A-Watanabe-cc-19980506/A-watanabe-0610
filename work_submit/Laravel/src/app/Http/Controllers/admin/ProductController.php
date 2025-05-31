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
  public function add(RegistProductRequest $request)
  {
    if (Gate::denies('access-admin')) {
      return redirect('top');
    }
    return view('admin.product.add');
  }
  public function add_table(RegistProductRequest $request)
  {
    DB::table('products')->insert([
      'category_id' => $request->input('category_id'),
      'name' => $request->input('name'),
      'price' => $request->input('price'),
      'image_path' => $request->file('image_path')->store('', 'public')
    ]);
    return redirect()->route('admin.product.list');
  }
  public function list()
  {
    if (Gate::denies('access-admin')) {
      return redirect('top');
    }
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
  public function detail($id)
  {
    if (Gate::denies('access-admin')) {
      return redirect('top');
    }
    $products = Product::find($id);
    return view('admin.product.detail', ['products' => $products]);
  }
  public function delete($id)
  {
    $puroduct = Product::find($id);
    $puroduct->delete();
    return redirect()->route(('admin.product.list'));
  }
  public function update(RegistProductRequest $request, $id)
  {
    DB::table('products')
      ->where('id', $id)
      ->update(['name' => $request->input('name'), 'price' => $request->input('price')]);
    return redirect()->route('admin.product.list');
  }
}

