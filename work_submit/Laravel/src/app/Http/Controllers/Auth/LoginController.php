<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // ログイン画面
    public function showLoginForm()
    {
        return view('Auth.login'); 
    }

   public function login(Request $request)
    {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        if (Auth::user()->is_admin == 1) {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }
    return back()->withErrors(['email' => '違う'])->withInput();
  }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); 
    }
}