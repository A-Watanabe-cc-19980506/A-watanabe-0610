<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
  public function show()
  {
    $products = Product::with('category')->get();
    if ($products->isEmpty()) {
      $products = [];
      return view('admin/product/top', compact('products'));
    }
    return view('admin/product/top', compact('products'));
  }

  public function add(){
    $categories = DB::table('categories')->get();
    return view('admin/product/add', compact('categories'));
  }

  public function addExec(RegistProductRequest $request)
  {
    $img = $request->file('image_path');
    if($request->hasFile('image_path')){
      $path = Storage::put('/public',$img);
      $path = explode('/',$path);
    }else{
      $path = null;
    }
    Product::create([
      'name' => $request['name'],
      'price' => $request['price'],
      'image_path' => $path[1],
      'category_id' => $request['category_id']
    ]);
    return redirect()->route('admin.product.top');
  }

  public function delete($id)
  {
    $delete = Product::find($id);
    $delete->delete();
    return redirect()->route('admin.product.top');
  }

  public function detail($id)
  {
    $detail = Product::find($id);
    $category = $detail->category;
    return view('admin/product/detail',compact('detail','category'));
  }
  
  public function update(UpdateProductRequest $request, $id)
  {
    $update = Product::find($id);
    $update->fill([
        'name' => $request->name,
        'price' => $request->price,
      ]);
    $update->save();
    return redirect()->route('admin.product.top');
  }
}
