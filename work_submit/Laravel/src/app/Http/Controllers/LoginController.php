<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;

class LoginController extends Controller
{
    // ログイン画面
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        // 認証
        if (Auth::attempt($credentials)) {

            // 管理ユーザー（role = 1）
            if (Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }

            // 一般ユーザー（role = 0）
            return redirect()->route('user.index');

        }

        // 認証失敗
        return back()->withErrors([
            'login' => '入力された情報に誤りがあります。',
         ])->withInput();
    }

    // ログアウト
    public function logout()
    {
        Auth::logout();
        return redirect('top'); // 未ログイントップ
    }
}