<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //ログイン画面を表示
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');


        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === User::ROLE_ADMIN) {
                return redirect()->route('admin.index');
            }

            return redirect()->route('home.index');
        }

        return back()
            ->withInput($request->except('password'))
            ->withErrors([
                'login_error' => '入力された情報に誤りがあります。'
            ]);
    }



    public function logout()
    {
        Auth::logout();
        return redirect()->route('home.index');
    }
}
