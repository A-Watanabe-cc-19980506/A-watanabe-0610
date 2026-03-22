<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(LoginRequest $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();

            if (Auth::user()->role == 1) {

                return redirect('/admin');

            } else {
            
                return redirect('/home');

            }
        }

        return back()->withErrors([
            'login' => '入力された情報に誤りがあります。',
        ])->withInput();
        // $credentials = $request->only('email', 'password');

        // if (Auth::attempt($credentials)) {
        
        //     $user = Auth::user();

        //     if ($user->role == 1) {

        //         return redirect('/admin');

        //     } else {

        //         return redirect('/home');
        //     }
        // }else {
        //     return back()->with('error');
        // }

    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

}
