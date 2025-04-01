<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /*
        public function auth(Request $request, $user)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = $this->guard()->user()->role;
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
*/
    
    public function auth(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin/');
        }

        return back()->withErrors([
            'failed' => '入力された情報に誤りがあります。'
        ]);
    }
        
}
