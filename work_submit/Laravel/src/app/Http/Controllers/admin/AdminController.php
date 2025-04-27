<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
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
    $image_data = Product::all()->pluck('image_path')->toArray();

    $Product_info = [];
    $Product_info['id_data'] = $id_data;
    $Product_info['name_data'] = $name_data;
    $Product_info['price_data'] = $price_data;
    $Product_info['image_data'] = $image_data;
    session()->put('credential',2);
    
    return view('users',['Product_info' => $Product_info]);
  }
}