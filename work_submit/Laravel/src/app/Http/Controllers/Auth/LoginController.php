<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function login(LoginRequest $request)
    {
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

    public function logout(LoginRequest $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.top');
    }
}