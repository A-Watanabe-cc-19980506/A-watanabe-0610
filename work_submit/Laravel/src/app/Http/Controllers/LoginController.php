<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('register.login'); 
    }
    public function login(Request $request)
    {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ], [
        'email.required' => 'メールアドレスは必ず入力してください。',
        'password.required' => 'パスワードは必ず入力してください。',
    ]);

        $credentials = $request->only('email', 'password');
       
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.index'); 
            }
            return redirect()->route('top'); 
        }

        return back()->withErrors([
            'email_false' => '入力された情報に誤りがあります。',
        ])->withInput($request->except('password'));
    }

     public function logout(Request $request)
   {
    Auth::logout(); 

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
   }
}