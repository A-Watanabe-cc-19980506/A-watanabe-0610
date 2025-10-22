<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return view('user.logout');

            if (Auth::user()->role === User::ROLE_ADMIN) {
                return redirect('/admin');
            }
            return redirect('/');
        }
        return view('user.login');
    }

    public function login(Request $request)
    {
        $validatedData = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => 'メールアドレスの形式で入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role === User::ROLE_ADMIN) {
                return redirect('/admin');
            }
            return redirect('/');
        }

        return back()->withErrors([
            'login' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
