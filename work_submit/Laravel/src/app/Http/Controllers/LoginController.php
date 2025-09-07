<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (\Illuminate\Support\Facades\Auth::check()) {
            return view('auth.logout'); // ← 認証済みならログアウト画面
            }
        return view('auth.login');     // ← 未ログインなら通常のログイン画面
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email'    => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required'    => 'メールアドレスは必須です。',
                'email.email'       => '有効なメールアドレス形式で入力してください。',
                'password.required' => 'パスワードは必須です。',
            ]
        );

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (auth()->user()->role === 1) {
                return redirect()->intended('/admin');
            }
            return redirect()->intended('/');
            }

        return back()->withErrors([
            // どちらの入力ミスでも email に紐づけて表示
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}