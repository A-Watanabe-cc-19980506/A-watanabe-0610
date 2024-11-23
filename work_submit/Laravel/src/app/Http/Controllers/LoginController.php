<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    // ログインフォーム画面を表示
    public function showLoginForm()
    {
        return view('login');
    }

    // 管理者ユーザー、一般ユーザーか判別をする。判別後は各指定された画面にリダイレクト
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role === 1) {
                return redirect()->intended('admin');
            } else {
                return redirect()->intended('user');
            }
        }

        return back()
            ->withInput()
            ->withErrors(['error' => '入力された情報に誤りがあります。']);
        
    }

    // ログアウト処理を行い、一般ユーザー画面にリダイレクト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.top');
    }
}
