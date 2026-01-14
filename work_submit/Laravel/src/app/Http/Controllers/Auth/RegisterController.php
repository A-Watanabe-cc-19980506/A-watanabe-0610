<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use App\Http\Requests\RegisterRequest;


class RegisterController extends Controller


{
    // 登録画面を表示
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // 登録処理
    public function register()
    {
        $data = session('register');

        if (!$data) {
            return redirect()->route('register.form');
        }

        User::create([
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kana' => $data['last_name_kana'],
            'first_name_kanji' => $data['first_name_kanji'],
            'last_name_kanji' => $data['last_name_kanji'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::USER,
        ]);

        session()->forget('register');
        // 完了終わったらログイン画面に移動
        return redirect()->route('register.complete');
    }


    // ログアウト
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }


    // エラーメッセージ出す
    public function confirm(RegisterRequest $request)
    {
        session(['register' => $request->validated()]);

        return view('auth.confirm');
    }

    // 戻るボタン押したときに保存される処理
    public function back(Request $request)
    {
        return redirect()
            ->route('register.form')
            ->withInput(session('register'));
    }

    public function showConfirm()
    {
        if (!session()->has('register')) {
            return redirect()->route('register.form');
        }

        return view('auth.confirm');
    }
}
