<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add(){
    $categories = Category::all()->toArray();
    return view('admin.product.add', compact('categories'));
  }

  // public function create(RegistProductRequest $request)
  // {
  //     session([
  //       'category_id' =>$request -> input('category_id'),
  //       'name' => $request -> input('name'),
  //       'price' => $request -> input('price'),
  //       'image_path' => $request -> input('image_path'),
  //     ]);
  //     return redirect('')
  // }
}
