<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    // ログインフォームを表示する
    public function showLoginForm()
    {
        return view('login');
    }

    // ログイン処理
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if(Auth::user()->role === 1){
                // 管理ユーザーの場合は/adminへリダイレクト
                return redirect()->intended('admin');
            } else {
                // 一般ユーザーの場合は/userへリダイレクト
                return redirect()->intended('user');
            }
        }
        
        $email = $request->email;
        // フォームデータをセッションに保存
        Session::flashInput([
            'email' => $email,
        ]);

        // 認証失敗時の処理
        return back()->withErrors(['error' => '入力された情報に誤りがあります。']);
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('user');
    }
}
