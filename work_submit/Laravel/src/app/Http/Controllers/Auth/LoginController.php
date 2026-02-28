<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        // ===== バリデーション =====
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        // ===== 認証処理 =====
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // role によってリダイレクト先を変える
            if (Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            } else {
                return redirect()->route('user.top');
            }
        }

        return back()->withErrors([
            'login' => 'メールアドレスまたはパスワードが違います。'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guest.top');
    }
}