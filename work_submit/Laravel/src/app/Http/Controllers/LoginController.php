<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginAuthRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Auth\Middleware\Authenticate;

class LoginController extends Controller
{

    public function logout(){
      if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
        Auth::logout();
        return redirect()->route('users');
      }else{
        return view('login');
      }
    }

    public function auth(LoginAuthRequest $request){
      $auth = Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')]);

      //ログイン認証
      if($auth){
        //管理者かどうかチェック
        if (Auth::user()->role == 1) {
          return redirect()->route('admin.index');
        }else{
          return redirect()->route('users');
        }
      }else{
        // ログインに失敗
        $error_msg = [];
        $error_msg['auth'] = '入力された情報に誤りがあります。';
        return view('login',['error_msg' => $error_msg]);
      }
    }
    public function index(){
      //管理ユーザー画面へ
        return view('admin.index');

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