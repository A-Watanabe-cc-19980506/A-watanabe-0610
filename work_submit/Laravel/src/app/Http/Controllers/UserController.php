<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\Favorite;
use App\Models\User;

class UserController extends Controller
{
    public function index(){
        //商品情報
        $products = Product::select('id', 'name', 'price', 'image_path')->get();
        $productInfo = [
            'id' => $products->pluck('id')->toArray(),
            'name' => $products->pluck('name')->toArray(), 
            'price' => $products->pluck('price')->toArray(),
            'image' => $products->pluck('image_path')->toArray()
        ];
        //税金の計算
        for( $i = 0 ;$i < count($productInfo['id']) ;$i++){
            $productInfo['price'][$i] = round($productInfo['price'][$i]*1.1);
        }

        //各ユーザーのお気に入り情報を取得
        $favorite = [];
        if(Auth::check()){
            $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
        }
        
        $auth_info = User::all();

        return view('users',['productInfo' => $productInfo],['favorite' => $favorite],['auth_info' => $auth_info]);
    }
    public function productDetail (Request $request,$id){
        //連想配列定義
        $productInfo = Product::where('id',$id)->first();
        $productInfo['price'] = number_format($productInfo['price']*1.1);

        //各ユーザーのお気に入り情報を取得
        $favorite = [];
        if(Auth::check()){
            $favorite = Favorite::all()->where('user_id',Auth::user()->id)->pluck('product_id')->toArray();
        }
        
        //お気に入りリストに今見ようとしてる商品があればハートを赤にする
        if(in_array($request->input('id'),$favorite)){
            $favorite['toggle'] = true;
        }else{
            $favorite['toggle'] = false;
        }

        return view('productDetail',['productInfo' => $productInfo],['favorite' => $favorite]);
    }

    public function notifications (Request $request){
        //お知らせ一覧の情報を取得し、お知らせ一覧へ渡す
        $today = Carbon::today();
        $startDay = Notification::whereDate('start_at', '<=', $today)->get();
        $endDay = Notification::whereDate('end_at', '>=', $today)->get();

        $activeNotification = $startDay->intersect($endDay);

        $createdAt = [];

        for($i = 0;$i < count($activeNotification) ;$i++){
            $createdAt[] = $activeNotification[$i]['created_at']->format('Y/m/d');
            $activeNotification[$i]['auth'] = $request->input('auth');
        }

        $notificationInfo = $activeNotification;
        $notificationInfo['created_at'] = $createdAt;

        return view('notification',['notificationInfo' => $notificationInfo]);
    }

    public function notificationDetail (Request $request,$id){
        $notificationInfo = Notification::where('id',$id)->first();
        
        return view('notificationDetail',['notificationInfo' => $notificationInfo]);
    }

    public function productsByCategory ($id){
        $categoryInfo = Product::where('category_id',"$id")->get();
        //税金の計算
        for( $i = 0 ;$i < count($categoryInfo) ;$i++){
            $categoryInfo[$i]['price'] = round($categoryInfo[$i]['price']*1.1);
        }

        return view('category',['categoryInfo' => $categoryInfo]);
    }
}
