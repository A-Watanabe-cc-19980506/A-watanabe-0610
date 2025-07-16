<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function loginForm()
    {
        if (auth()->check()) {
            return redirect()->route('logout');
        }
        return view('user.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'between:7,50'],
        ]);

        $userData = $request->only('email', 'password');

        if (Auth::attempt($userData)) {
            $user = Auth::user();

            if ($user->role === User::ROLE_ADMIN) {
                return redirect()->route('admin.index');
            } else {
                return redirect()->route('home');
            }
        }

        return back()->with([
            'errorMsg' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    // ログアウト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}