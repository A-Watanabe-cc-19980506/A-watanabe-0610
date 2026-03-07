<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin');
    }
    public function login(Request $request)
    {
       
        //管理者
        if (Auth::check() && Auth::id() ==1){
            return redirect()->route('admin');
        }
        //管理者以外
        elseif (Auth::check()){
            return redirect()->route('members_top');
        }
    }
	public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');

    }
}
