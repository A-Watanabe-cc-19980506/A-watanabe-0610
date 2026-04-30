<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginFormRequest;

class AuthController extends Controller
{
    const USER=0;
    const ADMIN=1;    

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

public function loginPost(LoginFormRequest $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $user = Auth::user();        
        if ($user->role === self::ADMIN) {
            return redirect()->route('admin.index');
        } else {
            return redirect()->route('user.top');
            }
    }

    return back()->withErrors([
        'email' => '入力された情報に誤りがあります。'
    ])->withInput();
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