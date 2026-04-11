<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;


class AuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    //登録画面・戻るでデータ残る
    public function showRegister(Request $request)
    {
        $data = $request->all();
        return view('register', compact('data'));
    }

    //確認画面
    public function confirm(RegisterRequest $request)
    {
        $data = $request->all();

        return view('confirm',compact('data'));
    }

    //管理者画面ログイン
    public function loginPost(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.index');
            }

            return redirect()->route('user.index');
        }
        
        return back()->withErrors(['email' => '入力された情報に誤りがあります。'
        ])->withInput($request->only('email'));
    }

    public function complete(Request $request)
    {
    User::create([
        'last_name_kana' => $request->last_name_kana,
        'first_name_kana' => $request->first_name_kana,
        'last_name_kanji' => $request->last_name_kanji,
        'first_name_kanji' => $request->first_name_kanji,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => User::USER
    ]);

    return view('complete');
}
    public function logout(Request $request)
    {
        // ログアウト処理
        Auth::logout();

        // セキュリティ対策
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // トップページへリダイレクト
        return redirect()->route('user.index');
    }
}