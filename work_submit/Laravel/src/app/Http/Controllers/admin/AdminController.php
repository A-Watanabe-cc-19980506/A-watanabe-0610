<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  public function index(){
    return view('admin.index');
  }

  public function back(){
    return redirect()->route('admin.index');
  }

  public function users(){
    //商品情報
    $id_data = Product::all()->pluck('id')->toArray();
    $name_data = Product::all()->pluck('name')->toArray();
    $price_data = Product::all()->pluck('price')->toArray();
    //税金の計算
    for( $i = 0 ;$i < count($id_data) ;$i++){
      $price_data[$i] = round($price_data[$i]*1.1);
    }
    $image_data = Product::all()->pluck('image_path')->toArray();

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['image_data'] = $image_data;


    //各ユーザーのお気に入り情報を取得
    $favorite = [];
    if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
      $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
    }
    
    return view('users',['Product_info' => $Product_info],['favorite' => $favorite]);
  }
}