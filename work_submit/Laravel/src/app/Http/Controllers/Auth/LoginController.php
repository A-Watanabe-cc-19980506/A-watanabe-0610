<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class LoginController extends Controller
{
    // ログイン画面
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

   public function login(Request $request)
    {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        if (Gate::allows('admin')) {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }
    return back()->withErrors(['email' => '入力された情報に誤りがあります。'])->withInput();
  }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); 
    }
}