<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister(Request $request)
    {
        return view('auth.register');
    }

    // 確認画面
    public function confirm(RegisterRequest $request)
    {
        // データ取得
        $validated = $request->validated();
        // セッションに保存
        $request->session()->put('register_data', $validated);
        // 確認画面表示・$dataで渡す
        return view('auth.register_confirm',[
            'data' => $validated
        ]);
    }

    public function back(Request $request)
    {
        // 入力値をセッションに保存
        $request -> flash();
        $data = $request->session()->get('register_data');

        return redirect()->route('register.form');
    }

    // 登録完了
    public function complete(Request $request)
    {
        $data = $request->session()->get('register_data');

        User::create([
            'last_name_kana'  => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => '0'
        ]);

        
        // 完了画面を表示
        return view('auth.register_complete');
    }
}

