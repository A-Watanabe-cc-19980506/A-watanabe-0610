<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login()
    {
       return view('login');
    }
    public function login_go(Request $request)
  {
      // バリデーション
      $user_name = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    // ログイン
     if (Auth::attempt($user_name)) {
        $request->session()->regenerate();
        return redirect()->intended('/'); // ログイン後のリダイレクト先
    }

    return back()->withErrors([
        'email' => '入力された情報に誤りがあります。',
        'password' => '入力された情報に誤りがあります。',
    ]);
  }
}