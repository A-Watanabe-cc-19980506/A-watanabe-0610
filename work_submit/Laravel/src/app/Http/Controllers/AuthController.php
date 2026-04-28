<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function top()
    {
     return view('index'); 
    }
    
      public function index()
    {
        return view('admin.index');
    }
    
    public function login()
    {
        return view('login'); 
    }

public function loginPost(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();

        if ($user->role === 1) {
            return redirect()->route('admin.index');
        } else {
            return redirect()->route('user.top');
            }
    }

    return back()->withErrors([
        'email' => 'ログインに失敗しました'
    ]);
}

    //ログアウト
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
}
}