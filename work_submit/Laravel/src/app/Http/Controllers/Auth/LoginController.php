<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        // ===== バリデーション =====
        $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'メールアドレスは必ず入力してください。',
                'email.email' => '正しいメールアドレス形式で入力してください。',
                'password.required' => 'パスワードは必ず入力してください。',
            ]
        );

        $credentials = $request->only('email', 'password');

        // ===== 認証処理 =====
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // role によってリダイレクト先を変える
            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.index');
            }
            return redirect()->route('user.top');
        }

        return back()->withErrors([
            'login' => '入力された情報に誤りがあります。'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.top');
    }
}