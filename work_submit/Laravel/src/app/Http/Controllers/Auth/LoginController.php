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

        // ===== 認証 =====
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate(); 

            return redirect('/');
        }

        return back()->withErrors([
            'login' => 'メールアドレスまたはパスワードが違います。'
        ]);
    }
}