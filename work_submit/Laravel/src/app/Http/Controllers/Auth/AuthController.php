<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('auth')->only('logout');
    }

    // ログインフォーム表示
    public function showLoginForm()
    {
        if (Auth::check()) {
            return view('auth.logout');
        }

        return view('auth.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ロールに応じたリダイレクト
            if (auth()->user()->role === User::ROLE_ADMIN) {
                return redirect('/admin');
            }
            return redirect('/');
        }

        return back()->withInput()->with('error', '入力された情報に誤りがあります。');
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 
        return redirect('/'); 
    }
}
