<?php

namespace App\Http\Controllers;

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
        return redirect()->intended('/mypage'); // ログイン後のリダイレクト先
    }

    return back()->withErrors([
        'email' => '入力された情報に誤りがあります。',
        'password' => '入力された情報に誤りがあります。',
    ]);
  }

public function mypage()
    {
        return view('mypage'); 
    }
// ログアウト
public function logout(Request $request)
{
    Auth::logout(); // ログアウト

    $request->session()->invalidate(); // セッション無効化
    $request->session()->regenerateToken(); // CSRFトークン再生成（セキュリティ対策）

    return redirect('/top'); // トップページなどへリダイレクト
}
// 管理者ログイン
    protected function authenticated(Request $request, $user)
{
    if ($user->role === '1') {
        return redirect('/admin'); // 管理者なら管理画面へ
    }

    return redirect('/mypage'); // 一般ユーザーは通常画面へ
}
}
