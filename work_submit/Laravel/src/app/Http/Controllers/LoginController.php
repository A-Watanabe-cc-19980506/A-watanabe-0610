<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\LoginRequest;
use App\Models\User;


class LoginController extends Controller
{
    /**
     * ログイン画面を表示する。
     *
     * @return \Illuminate\View\View
     */
    public function showLogin(): View
    {
        if (Auth::check()) {
            // ログイン状態でログイン画面に遷移しようとした場合、ログアウト画面を表示させる
            return view('auth.logout');
        }

        // 通常のログイン画面表示
        return view('auth.login');
    }

    /**
     * ログイン認証処理を行う。
     *
     * LoginRequestでバリデーション後、認証を試行する。
     * 成功時はユーザーのroleに応じたトップページへリダイレクトする。
     * 失敗時はエラーメッセージを添えてログイン画面へ戻す。
     *
     * @param  \App\Http\Requests\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        // 認証処理
        if (Auth::attempt($credentials)) {
            // 認証成功時の処理
            //セッションを再生成
            $request->session()->regenerate();

            // 認証済みユーザーを取得
            $user = Auth::user();

            // roleに応じたトップページへリダイレクト
            if ($user->role == User::ROLE_ADMIN) {
                // 管理者の場合
                return redirect()->route('admin.index');
            } else {
                // 一般ユーザーの場合
                return redirect()->route('user.index');
            }
        }

        // 認証失敗時の処理
        return back()->withErrors(['auth' => '入力された情報に誤りがあります。',])->onlyInput('email');
    }

    /**
     * ユーザーをログアウトさせる。
     *
     * ユーザーをログアウトさせ、セッションを無効化し、CSRFトークンを再生成する。
     * 処理完了後、トップページへリダイレクトする。
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        // ユーザーをログアウト
        Auth::logout();

        // セッションを無効化
        $request->session()->invalidate();

        // CSRFトークンを再生成
        $request->session()->regenerateToken();

        // トップページへリダイレクト
        return redirect()->route('user.index');
    }
}
