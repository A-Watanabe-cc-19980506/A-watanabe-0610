<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function showLoginForm()
    {
        return view('register.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
       

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 1) {
                return redirect()->route('admin.index'); 
            }

            return redirect()->route('top'); 
        }

        return back()->withErrors([
            'email' => '入力された情報に誤りがあります。',
        ]);
    }

     public function logout(Request $request)
   {
    Auth::logout(); 

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/No_Name');
   }
}