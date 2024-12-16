<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    public function showLogin(){
        return view('login');
    }

    public function login(LoginRequest $request){
        $credentials = $request->only('email','password');
        if(Auth::attempt($credentials)){     
                   
            $request->session()->regenerate();
            if (auth()->user()->role == 1) {
                return redirect()->intended('admin');
            } else {                 
                return redirect()->intended('laravel');
            }
        }

        return
            back() ->withErrors([
            'email' => '入力された情報に誤りがあります。',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('laravel.index');
    }
}
