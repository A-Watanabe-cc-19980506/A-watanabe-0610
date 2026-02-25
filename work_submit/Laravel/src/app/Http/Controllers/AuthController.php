<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'email'    => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'メールアドレスは必須です。',
                'email.email'    => '正しいメール形式で入力してください。',
                'password.required' => 'パスワードは必須です。',
            ]
        );

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            if (Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }
                return redirect()->route('user.index');
        }

        return back()->withErrors(
            [
                'email' => '入力された情報に誤りがあります。',
            ]
        )->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('main');
    }
}
