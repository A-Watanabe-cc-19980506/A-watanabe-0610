<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
  //ログイン画面表示
  public function showLogin(){
    return view('user.login');
  }

  // ログイン処理
  public function login(LoginRequest $request){  
    $credentials = $request->only('email', 'password');
      if (Auth::attempt($credentials)) {
         // 管理ユーザー
        if (Auth::user()->role === 1) {
          return redirect()->route('admin.index');
         // 一般ユーザー
        } else {
          return redirect()->route('top'); 
        }
      }
    // ログイン失敗時
    return back()->withInput()->withErrors([
     'credentials' => '入力された情報に誤りがあります。',
    ]);
  }

  // ログアウト処理
  public function logout(){
    Auth::logout();
      return redirect()->route('top');
  }
}