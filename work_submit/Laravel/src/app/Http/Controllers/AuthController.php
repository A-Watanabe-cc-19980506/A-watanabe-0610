<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class AuthController extends Controller
{
    //  ログイン画面表示
    public function showLogin()
    {
        return response()
            ->view('login')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    //  ログイン処理
    public function login(Request $request)
    {
        // 1. 入力値のバリデーション
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. 認証の実行（DBのパスワードハッシュと照合される）
        if (Auth::attempt($credentials)) {
            // セッション固定攻撃対策：ログイン成功時にセッションIDを再生成
            $request->session()->regenerate();

            // ユーザー情報を取得
            $user = Auth::user();

            // roleの値によって分ける
                    if ((int)$user->role === 1) {
                return redirect('/admin/top');
            } else {
                return redirect('/user/top');
            }
        }

        //エラー時
        return back()->withErrors([
            'email' => '入力された情報に誤りがあります。',
        ])->onlyInput('email');
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}