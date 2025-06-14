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

  public function admin_top(){
    return redirect()->route('admin.index');
  }

  public function users(){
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