<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistProductRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function add(RegistProductRequest $request)
  {
    return view('admin.product.add');
  }
  public function add_table(RegistProductRequest $request){
    DB::table('products')->insert([
      'category_id' => $request->input('category_id'),
      'name' => $request->input('name'),
      'price' => $request->input('price'),
      'image_path' => $request->file('image_path'),
    ]);
  }
  public function list()
  {
    return view('admin.product.list');
  }
}
