<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;    

class LoginController extends Controller
{
    public function login_display()
    {
        if (Auth::check()) {
            return view('auth.logout');
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user() && Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }
            return redirect()->route('home');
        }

        return back()
            ->with(['login_error' => '入力された情報に誤りがあります。'])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}