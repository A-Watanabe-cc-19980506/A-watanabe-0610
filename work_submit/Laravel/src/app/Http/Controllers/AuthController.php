<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }
    public function login(LoginRequest $request)
    {
        $credential = $request->only('email', 'password');

        //ログイン認証
        if (Auth::attempt($credential)){
            $request->session()->regenerate();
            //管理者
              if (Auth::user()->role == 1){
              return redirect()->route('admin.index');
             }else {
              return redirect()->route('members.top');
             }
             }
        //エラー
        return back ()->withErrors([
            'login_error' => '入力された情報に誤りがあります。',
        ])->withInput();
    } 

	public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');

    }
}
