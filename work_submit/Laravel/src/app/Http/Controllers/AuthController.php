<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ログイン画面
    public function index()
    {
        return view('auth.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required',
            ],
            [
                'email.required' => 'メールアドレスは必須です。',
                'password.required' => 'パスワードは必須です。',
            ]
        );

        // 登録されてないユーザーでログインした場合
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()
                ->withErrors([
                    'login' => '入力された情報に誤りがあります。',
                ])
                ->withInput();
        }

        //ユーザーか管理者か分岐
        $user = Auth::user();

        if ($user->role === 1) {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }

    // ログアウト
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
