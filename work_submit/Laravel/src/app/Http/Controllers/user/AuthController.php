<?php

namespace App\Http\Controllers\user;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    public function loginView()
    {
        return view('user.login');
    }

    /**
     * 認証の試行を処理
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function userLogin(LoginRequest $request)
    {
        if(Auth::attempt(['email' => $request -> email, 'password' => $request -> password, 'role' => 0,]))
        {
            $request->session()->regenerate();
            return redirect()->route('top');
        }
        elseif(Auth::attempt(['email' => $request -> email, 'password' => $request -> password, 'role' => 1,]))
        {
            $request->session()->regenerate();
            $request->session()->put('admin_auth', 'true');
            return redirect()->route('admin.index');
        }

        return back()->withInput()->withErrors([
            'false' => '入力された情報に誤りがあります。',
        ]);
    }

    public function userLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('top');
    }
}

