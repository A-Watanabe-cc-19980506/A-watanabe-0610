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
    $products = Product::select('id', 'name', 'price', 'image_path')->get();
    $Product_info = [
      'id_data' => $products->pluck('id')->toArray(),
      'name_data' => $products->pluck('name')->toArray(), 
      'price_data' => $products->pluck('price')->toArray(),
      'image_data' => $products->pluck('image_path')->toArray()
    ];
    //税金の計算
    for( $i = 0 ;$i < count($Product_info['id_data']) ;$i++){
      $Product_info['price_data'][$i] = round($Product_info['price_data'][$i]*1.1);
    }

    //各ユーザーのお気に入り情報を取得
    $favorite = [];
    if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
      $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
    }
    
    return view('users',['Product_info' => $Product_info],['favorite' => $favorite]);
  }
}