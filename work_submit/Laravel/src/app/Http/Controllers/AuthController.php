<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Requests\LoginAuthRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Favorite;

class AuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
            $this->middleware('guest')
                 ->only(['register', 'confirm', 'complete', 'login', 'login.auth']);
            $this->middleware('auth')
                 ->only([ 'logout']);
    }

    public function register(){
        return view('register');
      }

    public function confirm(RegistUserRequest $request){

      $last_name_kana = $request -> input('last_name_kana');
      $first_name_kana = $request -> input('first_name_kana');
      $last_name_kanji = $request -> input('last_name_kanji');
      $first_name_kanji = $request -> input('first_name_kanji');
      $email = $request -> input('email');
      $password = $request -> input('password');
      
      $request -> session() -> put('last_name_kana',$last_name_kana);
      $request -> session() -> put('first_name_kana',$first_name_kana);
      $request -> session() -> put('last_name_kanji',$last_name_kanji);
      $request -> session() -> put('first_name_kanji',$first_name_kanji);
      $request -> session() -> put('email',$email);
      $request -> session() -> put('password',$password);
      
      return view('confirm',compact('last_name_kana','first_name_kana','last_name_kanji','first_name_kanji','email','password'));
    }

    public function complete()
    {    
      User::create([
        "last_name_kana" =>  session() -> get('last_name_kana'),
        "first_name_kana" => session() -> get('first_name_kana'),
        "last_name_kanji" => session() -> get('last_name_kanji'),
        "first_name_kanji" => session() -> get('first_name_kanji'),
        "email" => session() -> get('email'),
        "password" => Hash::make(session() -> get('password')),
        "role" => 0
      ]);

      return view('complete');
    }

    public function login(){
        return view('login');
    }

    public function auth(LoginAuthRequest $request){
      $auth = Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')]);

      //ログイン認証
      if($auth){
        //管理者かどうかチェック
        if (Auth::user()->role == 1) {
          return redirect()->route('index');
        }else{
          return redirect()->route('users');}
      }else{
        // ログインに失敗
        $error_msg = [];
        $error_msg['auth'] = '入力された情報に誤りがあります。';
        return view('login',['error_msg' => $error_msg]);
      }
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
