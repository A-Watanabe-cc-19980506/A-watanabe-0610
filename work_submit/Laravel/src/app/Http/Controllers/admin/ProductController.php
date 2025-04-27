<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Facade\Ignition\QueryRecorder\Query;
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
    $image = $request -> file('image_path') -> getClientOriginalName();
    //ポストされたカテゴリーIDに応じて番号を割り振る
    $category = ['ファッション' => '0','ホビー' => '1','書籍' => '2'];
    $post_category = $request -> get('category_id');
    $category_list = ['ファッション','ホビー','書籍'];
    $category_id = $category["$post_category"];

    if(in_array($post_category,$category_list)){
      $category_id = $category["$post_category"];
      Product::create([
        "name" =>  $request -> get('name'),
        "price" => $request -> get('price'),
        "image_path" => $image,
        "category_id" => $category_id
      ]);

      //商品情報
      $id_data = Product::all()->pluck('id')->toArray();
      $name_data = Product::all()->pluck('name')->toArray();
      $price_data = Product::all()->pluck('price')->toArray();
      $category_data = Product::all()->pluck('category_id')->toArray();
  
      for( $i = 0 ;$i < count($id_data) ;$i++){
        $category_name[] = array_keys($category, $category_data[$i]);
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
    $category_data = Product::all()->pluck('category_id')->toArray();
    $category = ['ファッション' => '0','ホビー' => '1','書籍' => '2'];
    
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $category_name[] = array_keys($category, $category_data[$i]);
    }

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['category_name'] = $category_name;
      
    return view('admin.product.list', ['Product_info' => $Product_info]);
  }

  public function detail(Request $request){
    $id = $request -> input('id');
    //dd($id);
    $id_data = Product::all()->pluck('id')->toArray();
    $product_id = $id_data["$id"];
    //dd($product_id);
    $record_info = Product::where('id',$product_id)->first();
    $category = ['ファッション' => '0','ホビー' => '1','書籍' => '2'];
    $record_info['category_id'] = array_keys($category,$id);
    //dd($record_info['category_id']);
    return view('admin.product.detail',['record_info' => $record_info]);
  }

  public function update(ProductdetailRequest $request){
    //dd($request);
    $product = Product::where('id',$request->id)->first();
    //dd($product);
    $product->update([  
        "name" => $request->name,  
        "price" => $request->price,  
    ]);

    //ポストされたカテゴリーIDに応じて番号を割り振る
    $category = ['ファッション' => '0','ホビー' => '1','書籍' => '2'];

    //連想配列定義
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();
    $category_data = Product::all()->pluck('category_id')->toArray();

    //数字のカテゴリIDを文字列に戻す
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $category_name[] = array_keys($category, $category_data[$i]);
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
    //dd($id);
    $id_data = Product::all()->pluck('id')->toArray();
    $product_id = $id_data["$id"];
    $record_info = Product::where('id',$product_id)->first();
    $record_info->forceDelete();

    //ポストされたカテゴリーIDに応じて番号を割り振る
    $category = ['ファッション' => '0','ホビー' => '1','書籍' => '2'];

    //連想配列定義
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();
    $category_data = Product::all()->pluck('category_id')->toArray();

    //数字のカテゴリIDを文字列に戻す
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $category_name[] = array_keys($category, $category_data[$i]);
    }

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['category_name'] = $category_name;

    return view('admin.product.list',['Product_info' => $Product_info]);
  }
}