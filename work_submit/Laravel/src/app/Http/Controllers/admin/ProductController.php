<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\RegistUpdateRequest;
use Illuminate\Support\Facades\DB;


//商品登録
class ProductController extends Controller
{
  //商品登録画面表示
  public function add(){
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }
  //商品登録処理
  public function productAdd(RegistProductRequest $request){
    //画像アップロード
    $dir = 'product_img';
    $file = $request->file('image_path')->getClientOriginalName();
    $request->file('image_path')->storeAs('public/'. $dir , $file);
    //登録処理
      Product::create([
        'name'        => $request['name'],
        'price'       => $request['price'],
        'category_id' => $request['category_id'],
        'image_path'  => 'storage/' . $dir . '/' . $file
      ]);
    return redirect()->route('admin.product.list');
  }
  //商品一覧画面表示
  public function product(){
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
  //商品削除
  public function delete($id){
    $product = Product::find($id);
    $product->delete();
    return redirect()->route('admin.product.list');
  }
  //商品詳細表示
  public function detail($id){
    $product = Product::find($id);
    return view('admin.product.detail', compact('product'));
  }
  //商品更新処理
  public function update(RegistUpdateRequest $request, $id){
    $product = Product::find($id);
    $result = $product->fill([
      'name' => $request->name,
      'price' => $request->price,
    ])->save();
    return redirect()->route('admin.product.list');
  }
}
