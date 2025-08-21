<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;    

class LoginController extends Controller
{
    // ログイン画面を表示
    public function showLoginForm()
    {
        if (Auth::check()) {
            return view('auth.logout');
        }

        // 未ログインなら通常のログイン画面
        return view('auth.login');
    }

    // ログイン処理（POST）
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // 認証
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user() && Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }
            return redirect()->route('user.home');
        }

        // 認証失敗
        return back()
            ->with(['login_error' => '入力された情報に誤りがあります。'])
            ->withInput($request->only('email'));
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();

        // セッションを無効にして新しいトークンにする
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}