<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Session;

use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
  public function add(){
    return view('admin.product.add');
    // $categories = Category::all()->toArray();
    // return view('admin.product.add', compact('categories'));
  }

  public function addvalidation(RegistProductRequest $request){
    $image = $request->file('image_path');
    $request->image_path = $image->store('public/img');
    $products = new Product();
    $products->name = $request->name;
    $products->price = $request->price;
    $products->image_path = $request->image_path;
    $products->category_id = $request->category_id;
    $products->save();

    $data = Product::all();
 
    return view('admin.product.regist_list', ['data' => $data]);
}

public function softdelete(int $id)
{
  $softdelete = Product::find($id);
  $softdelete->delete();
  return redirect()->route('admin.product.regist_list.redirect');
}

public function redirect(){
  DB::table('products')
                 ->join('categories', 'products.category_id', '=', 'categories.id')
                 ->get();
  $data = Product::all();
  return view('admin.product.regist_list', ['data' => $data]);
}

public function detail($id)
    {
        DB::table('products')
                 ->join('categories', 'products.category_id', '=', 'categories.id')
                 ->get();
        $data2 = Product::find($id);

                 return view('admin.product.detail', ['data2' => $data2]);
}

public function update(RegistProductRequest $request, $id)
    {
      $data2 = Product::find($id);
      $data2->update($request->all());
      return redirect()->route('admin.product.regist_list.redirect');
    }
}