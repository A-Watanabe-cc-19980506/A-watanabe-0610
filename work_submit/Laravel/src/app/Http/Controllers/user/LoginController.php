<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(){
        return view('user.login.login');
    }

    public function auth(Request $request, $user)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
           // $role = $this->guard()->user()->role;
            if($user->role == '1'){
                return redirect()->intended ('admin/index');
            }elseif($user->role == 0){
            return redirect()->intended('user/top');
            }
        }

        return back()->withErrors([
            'failed' => 'The provided credentials do not match our records.です。'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('user/top');
    }
}
