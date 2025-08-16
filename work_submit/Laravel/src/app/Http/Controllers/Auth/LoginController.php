<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // ログイン画面を表示
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ログイン処理（POST）
    public function login(Request $request)
    {
        // バリデーション
        $credentials = $request->validate([
            'email'    => ['required'],
            'password' => ['required'],
        ], [
            'email.required'    => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
        ]);

        // 認証
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user() && Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }
            return redirect()->route('user.home');

            return redirect()->intended('/');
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
