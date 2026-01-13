<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\User;

class AuthController extends Controller
{
    // ログイン画面
    public function index()
    {
        return view('auth.login');
    }

    // ログイン処理
    public function login(LoginRequest $request)
    {
        // 登録されてないユーザーでログインした場合
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()
                ->withErrors([
                    'login' => '入力された情報に誤りがあります。',
                ])
                ->withInput();
        }

        //ユーザーか管理者か分岐
        $user = Auth::user();

        if ($user->role === User::ADMIN) {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }

    // ログアウト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');

    }
}
