<?php

 namespace App\Http\Controllers;

 use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
 use Illuminate\Foundation\Bus\DispatchesJobs;
 use Illuminate\Foundation\Validation\ValidatesRequests;
 use Illuminate\Routing\Controller as BaseController;

 class Controller extends BaseController
 {
     use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
     public function index(){
        return view('admin.index');
      }


  public function user(){
    //商品情報
    $products = Product::select('id', 'name', 'price', 'image_path')->get();
    $product_info = [
      'id' => $products->pluck('id')->toArray(),
      'name' => $products->pluck('name')->toArray(), 
      'price' => $products->pluck('price')->toArray(),
      'image' => $products->pluck('image_path')->toArray()
    ];
    //税金の計算
    for( $i = 0 ;$i < count($product_info['id']) ;$i++){
      $product_info['price'][$i] = round($product_info['price'][$i]*1.1);
    }

    //各ユーザーのお気に入り情報を取得
    $favorite = [];
    if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
      $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
    }
    
    return view('users',['product_info' => $product_info],['favorite' => $favorite]);
  }
 }