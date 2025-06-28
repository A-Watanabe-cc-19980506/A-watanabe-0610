<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\Favorite;

class UserController extends Controller
{
    public function product_info (Request $request){
        //連想配列定義
        $product_info = Product::where('id',$request -> input('id'))->first();
        $product_info['price'] = number_format($product_info['price']*1.1);

        //各ユーザーのお気に入り情報を取得
        $favorite = [];
        if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
            $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
        }
        
        //お気に入りリストに今見ようとしてる商品があればハートを赤にする
        if(in_array($request -> input('id'),$favorite)){
            $favorite['toggle'] = true;
        }else{
            $favorite['toggle'] = false;
        }

        return view('product_info',['product_info' => $product_info],['favorite' => $favorite]);
    }

    public function  undo(){
        if(Auth::id() != NULL && Auth::user()->role == 1){
            return redirect()->route('admin.index');
        }else{
            return redirect()->route('register');
        }
    }

    public function notification (Request $request){
        //お知らせ一覧の情報を取得し、お知らせ一覧へ渡す
        $today = Carbon::today();
        $start_day = Notification::whereDate('start_at', '<=', $today)->get();
        $end_day = Notification::whereDate('end_at', '>=', $today)->get();

        $active_notification = $start_day -> intersect($end_day);

        $created_at = [];

        for($i = 0;$i < count($active_notification) ;$i++){
            $created_at[] = $active_notification[$i]['created_at'] -> format('Y/m/d');
            $active_notification[$i]['auth'] = $request -> input('auth');
        }

        $notification_info = $active_notification;
        $notification_info['created_at'] = $created_at;

        return view('notification',['notification_info' => $notification_info]);
    }

    public function notification_info (Request $request){
        //お知らせ一覧を取得
        $today = Carbon::today();
        $start_day = Notification::whereDate('start_at', '<=', $today)->get();
        $end_day = Notification::whereDate('end_at', '>=', $today)->get();
        $active_notification = $start_day -> intersect($end_day);

        $notification_info = $active_notification[$request -> input('id')];
        
        return view('notification_info',['notification_info' => $notification_info]);
    }

    public function fashion (){
        //商品情報
        $id = Product::select('id')->where('category_id',1)->get();
        $name = Product::select('name')->where('category_id',1)->get();
        $price = Product::select('price')->where('category_id',1)->get();
        //税金の計算
        for( $i = 0 ;$i < count($id) ;$i++){
            $price[$i] = round($price[$i]['price']*1.1);
        }
        $image = Product::select('image_path')->where('category_id',1)->get();

        $product_info = [
            'id_data' => $id,
            'name_data' => $name,
            'price_data' => $price,
            'image_data' => $image
        ];

        return view('fashion',['product_info' => $product_info]);
    }
    
    public function logout(){
        if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
          Auth::logout();
          return redirect()->route('users');
        }else{
          return view('login');
        }
      }
}
