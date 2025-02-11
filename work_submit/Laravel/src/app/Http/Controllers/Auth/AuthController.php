<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * ログイン画面を表示
     */
    public function showLoginForm()
    {
        return view('auth.login'); // `resources/views/auth/login.blade.php` を表示
    }

    /**
     * ログイン処理
     */
    public function login(Request $request)
    {
        // バリデーション
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // 認証処理
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->intended('/リダイレクト先？'); // 成功時 `/home` へリダイレクト
        }

        // 認証失敗時
        return back()->withErrors(['email' => '違う'])->withInput();
    }

    /**
     * ログアウト処理
     */
    public function logout()
    {
        Auth::logout();
        return redirect('/login'); // ログアウト後、ログイン画面へ
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // 登録処理
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        return redirect()->route('register_confirm')->with('success', '登録が完了しました。登録内容を確認してください。');
    }

    public function showRegisterConfirm()
    {
        return view('auth.register_confirm');
    }
}
