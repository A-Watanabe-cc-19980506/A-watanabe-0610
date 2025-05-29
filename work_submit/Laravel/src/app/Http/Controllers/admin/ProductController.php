<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Requests\ProductaddRequest;
use App\Http\Requests\ProductdetailRequest;

class ProductController extends Controller
{
  public function add(){
    return view('admin.product.add');
  }

  public function regist(ProductaddRequest $request){
    //イメージパス
    $dir = 'img/category';
    $request->file('image_path')->store('public/' . $dir);
    $category = Category::all()->where('category',$request -> category_id)->first();

    if(isset($category)){
      Product::create([
        "name" =>  $request -> get('name'),
        "price" => $request -> get('price'),
        "image_path" => $request->file('image_path') -> hashName(),
        "category_id" => $category['id']
      ]);

      //データベースの商品情報をまとめて取得
      $id_data = Product::all()->pluck('id')->toArray();
      $name_data = Product::all()->pluck('name')->toArray();
      $price_data = Product::all()->pluck('price')->toArray();

      $category_name = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
      for( $i = 0 ;$i < count($id_data) ;$i++){
        $category_name[$i] = (array)$category_name[$i];
      }
      $products = Product::select('id', 'name', 'price', 'image_path')->get();
  
    $Product_info = [
      'id_data' => $products->pluck('id')->toArray(),
      'name_data' => $products->pluck('name')->toArray(), 
      'price_data' => $products->pluck('price')->toArray(),
      'image_data' => $products->pluck('image_path')->toArray()
    ];
    //税金の計算
    for( $i = 0 ;$i < count($Product_info['id_data']) ;$i++){
      $price_data[$i] = round($price_data[$i]*1.1);
    }
      $Product_info = [];
      $Product_info['id_data'] = $id_data;
      $Product_info['name_data'] = $name_data;
      $Product_info['price_data'] = $price_data;
      $Product_info['category_name'] = $category_name;
      $Product_info['error_msg'] = [];
      
      return view('admin.product.list', ['Product_info' => $Product_info]);
    }else{
      $error_msg = '存在しないカテゴリです。';
      return view('admin.product.add', ['error_msg' => $error_msg]);
    }
  }

  public function list(){
    //商品情報
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();

    $category_name = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
      for( $i = 0 ;$i < count($id_data) ;$i++){
        $category_name[$i] = (array)$category_name[$i];
      }
    
    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['category_name'] = $category_name;
      
    return view('admin.product.list', ['Product_info' => $Product_info]);
  }

  public function detail(Request $request){
      //パラメータを取得する
      $id = $request -> input('id'); 
      //全てのIDデータを取得する
      $id_data = Product::all()->pluck('id')->toArray(); 
      //製品IDを定義
      $product_id = $id_data["$id"];
      //製品IDからレコードを取得
      $record_info = Product::where('id',$product_id)->first();
      //カテゴリ情報を取得
      $category_name = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
      for( $i = 0 ;$i < count($id_data) ;$i++){
        $category_name[$i] = (array)$category_name[$i];
      }
      //レコードのカテゴリーを数字から文字列へ変換
      $record_info['category_id'] = $category_name[$id]['category'];
      
      return view('admin.product.detail',['record_info' => $record_info]);
  }

  public function update(ProductdetailRequest $request){
    //リクエストから変更したいレコード取得
    $product = Product::where('id',$request->id)->first();
    //リクエストの内容をレコードに挿入
    $product->update([  
        "name" => $request->name,  
        "price" => $request->price,  
    ]);

    //連想配列定義
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();
    //カテゴリ情報を取得
    $category_name = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $category_name[$i] = (array)$category_name[$i];
    }

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['category_name'] = $category_name;

    return view('admin.product.list',['Product_info' => $Product_info]);
  }

  public function delete(Request $request){
    $id = $request -> input('id');
    $id_data = Product::all()->pluck('id')->toArray();
    $product_id = $id_data["$id"];
    $record_info = Product::where('id',$product_id)->first();
    $record_info->forceDelete();

    //連想配列定義
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();
    //カテゴリ情報を取得
    $category_name = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $category_name[$i] = (array)$category_name[$i];
    }
    

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['category_name'] = $category_name;

    return view('admin.product.list',['Product_info' => $Product_info]);
  }
}