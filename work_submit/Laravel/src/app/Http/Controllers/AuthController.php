<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ログイン各画面表示
    public function showLogin() 
    {
        if (Auth::check()) {

            // ログイン済みならログアウト画面を表示
            return view('user.logout');

            // 管理ユーザーの場合
            if (Auth::user()->role === 1) {
                return redirect('/admin');
            }

            // 一般ユーザーの場合
            return redirect('/');
        }

        // 未ログインならログイン画面を表示
        return view('user.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        // バリデーション
        $validatedData = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => 'メールアドレスの形式で入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
        ]);

        // 認証処理
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            // 管理ユーザーの場合
            if (Auth::user()->role === 1) {
                return redirect('/admin');
            }

            // 一般ユーザーの場合
            return redirect('/');
        }

        // 認証失敗時
        return back()->withErrors([
            'login' => '入力された情報に誤りがあります。',
        ])->withInput(); // 入力保持（emailのみ）
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // ログアウト後はトップ画面へ
    }
}
