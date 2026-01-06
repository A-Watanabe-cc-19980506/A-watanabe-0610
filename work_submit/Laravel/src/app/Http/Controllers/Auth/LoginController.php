<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// 今この人、ログインしてる？」を管理してる係　形で覚えればおｋ
use Illuminate\Support\Facades\Auth;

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
        // フォームから来た中で、email, passwordだけ抜き出してる
        $credentials = $request->only('email', 'password');

        // このメールとパスワードで、ログイン試してみて、成功したらー
        if (Auth::attempt($credentials)) {
            // 今ログインした人の役割（role）を見て、管理者（1）だったら――
            if (Auth::user()->role == 1) {
                // 管理者ページに行かせる
                return redirect('/admin');
            }
            // 管理者じゃなかったら普通のトップページへ
            return redirect('/');
        }
        // そもそもログイン失敗してたら元の画面に戻してエラーメッセージ出す
        return back()->withErrors([
            'email' => 'ログインに失敗しました',
        ]);
    }
}
