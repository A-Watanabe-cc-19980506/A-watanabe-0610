<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    use AuthenticatesUsers;

    protected function redirectTo()
    {
        // 管理者なら /admin へ
        if (auth()->user()->role === User::ROLE_ADMIN) {
            return '/admin';
        }
        // それ以外は /home へ
        return '/';
    }

    public function __construct()
    {
        $this->middleware('auth')->only('logout');
        //$this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return view('auth.logout');
        }

        return view('auth.login');
    }

    public function logout(Request $request)
    {
        Auth::logout(); 

        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 

        return redirect('/'); 
    }
}
