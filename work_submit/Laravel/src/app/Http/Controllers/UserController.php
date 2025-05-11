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
        //パラメータから製品IDを定義
        $id = $request -> input('id');
        $id_data = Product::all()->pluck('id')->toArray();
        $product_id = $id_data["$id"];

        //連想配列定義
        $id_data = Product::where('id',$product_id)->first();
        $id_data['price'] = number_format($id_data['price']*1.1);

        //各ユーザーのお気に入り情報を取得
        $favorite = [];
        if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){
            $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
        }
        
        //お気に入りリストに今見ようとしてる商品があればハートを赤にする
        if(in_array("$product_id",$favorite)){
            $favorite['toggle'] = true;
        }else{
            $favorite['toggle'] = false;
        }

        return view('product_info',['id_data' => $id_data],['favorite' => $favorite]);
    }

    public function getAccess (){
        //商品情報とログイン状況の識別番号を製品情報の配列に格納
        $id_data = Product::all()->pluck('id')->toArray();
        $name_data = Product::all()->pluck('name')->toArray();
        $price_data = Product::all()->pluck('price')->toArray();
        $image_data = Product::all()->pluck('image_path')->toArray();

        $Product_info = [];
        $Product_info['id_data'] = $id_data;
        $Product_info['name_data'] = $name_data;
        $Product_info['price_data'] = $price_data;
        $Product_info['image_data'] = $image_data;

        return view('users',['Product_info' => $Product_info]);
    }

    public function filter (Request $request){
        if(Auth::id() != NULL && Auth::user()->role == 1){
            return redirect()->route('admin.index');
        }else{
            return redirect()->route('register');
        }
    }

    public function back (Request $request){
        return redirect()->route('users');
    }

    public function announcement_list (Request $request){
        //お知らせ一覧の情報を取得し、お知らせ一覧へ渡す
        $today = Carbon::today();
        $start_day = Notification::whereDate('start_at', '<=', $today)->get();
        $end_day = Notification::whereDate('end_at', '>=', $today)->get();

        $active_anc = $start_day -> intersect($end_day);

        $created_at = [];

        for($i = 0;$i < count($active_anc) ;$i++){
            $created_at[] = $active_anc[$i]['created_at'] -> format('Y/m/d');
            $active_anc[$i]['auth'] = $request -> input('auth');
        }

        $Notification_info = $active_anc;
        $Notification_info['created_at'] = $created_at;

        return view('announcement',['Notification_info' => $Notification_info]);
    }

    public function announcement_detail (Request $request){
        //パラメータ取得
        $id = $request -> input('id');
        //お知らせ一覧を取得
        $today = Carbon::today();
        $start_day = Notification::whereDate('start_at', '<=', $today)->get();
        $end_day = Notification::whereDate('end_at', '>=', $today)->get();
        $active_anc = $start_day -> intersect($end_day);

        $Notification_info = $active_anc[$id];
        $Notification_info['text'] = wordwrap($Notification_info['text'],1,'<br/>');
        
        return view('anc_detail',['Notification_info' => $Notification_info]);
    }

    public function fashion (Request $request){
        //商品情報
        $id_data = Product::select('id')->where('category_id',1)->get();
        $name_data = Product::select('name')->where('category_id',1)->get();
        $price_data = Product::select('price')->where('category_id',1)->get();
        //税金の計算
        for( $i = 0 ;$i < count($id_data) ;$i++){
            $price_data[$i] = round($price_data[$i]['price']*1.1);
        }
        $image_data = Product::select('image_path')->where('category_id',1)->get();

        $Product_info = [];
        $Product_info['id_data'] = $id_data;
        $Product_info['name_data'] = $name_data;
        $Product_info['price_data'] = $price_data;
        $Product_info['image_data'] = $image_data;

        return view('fashion',['Product_info' => $Product_info]);
    }

    public function hobby (Request $request){
        //商品情報
        $id_data = Product::select('id')->where('category_id',2)->get();
        $name_data = Product::select('name')->where('category_id',2)->get();
        $price_data = Product::select('price')->where('category_id',2)->get();
        //税金の計算
        for( $i = 0 ;$i < count($id_data) ;$i++){
            $price_data[$i] = round($price_data[$i]['price']*1.1);
        }
        $image_data = Product::select('image_path')->where('category_id',2)->get();

        $Product_info = [];
        $Product_info['id_data'] = $id_data;
        $Product_info['name_data'] = $name_data;
        $Product_info['price_data'] = $price_data;
        $Product_info['image_data'] = $image_data;

        return view('hobby',['Product_info' => $Product_info]);
        
    }

    public function book (Request $request){
        //商品情報
        $id_data = Product::select('id')->where('category_id',3)->get();
        $name_data = Product::select('name')->where('category_id',3)->get();
        $price_data = Product::select('price')->where('category_id',3)->get();
        //税金の計算
        for( $i = 0 ;$i < count($id_data) ;$i++){
            $price_data[$i] = round($price_data[$i]['price']*1.1);
        }
        $image_data = Product::select('image_path')->where('category_id',3)->get();

        $Product_info = [];
        $Product_info['id_data'] = $id_data;
        $Product_info['name_data'] = $name_data;
        $Product_info['price_data'] = $price_data;
        $Product_info['image_data'] = $image_data;

        return view('books',['Product_info' => $Product_info]);
    }
}
