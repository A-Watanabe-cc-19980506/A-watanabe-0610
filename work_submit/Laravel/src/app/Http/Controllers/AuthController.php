<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ログイン画面表示
    public function showLogin()
    {
        return view('auth.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        // バリデーション
        $request->validate(
            [
                'email'    => 'required|email',
                'password' => 'required',
            ],
            [
                'email.required'    => 'メールアドレスは必須項目です。',
                'email.email'       => '正しいメール形式で入力してください。',
                'password.required' => 'パスワードは必須項目です。',
            ]
        );

        // 認証処理
        if (Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();

            if ((int) Auth::user()->role === 1) {
                return redirect()->route('admin.index');
            }

            return redirect()->route('top');
        }

        // 認証失敗
        return back()
            ->withErrors([
                'login' => 'メールアドレスまたはパスワードが正しくありません。',
            ])
            ->withInput();
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('top');
    }
}
