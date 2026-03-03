<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // 入力画面
    public function index()
    {
        return view('auth.register');
    }

    // 確認画面（POSTのみ）
    public function confirm(UserRegisterRequest $request)
    {
        // セッションに保存
        $request->session()->put('register_inputs', $request->all());

        return view('auth.register_confirm', [
            'inputs' => $request->all(),
        ]);
    }

    // 戻る
    public function back(Request $request)
    {
        return redirect()->route('register')
            ->withInput();
    }

    // 登録処理（POST）
    public function store(Request $request)
    {
        // セッションから取得
        $inputs = $request->session()->get('register_inputs');

        if (!$inputs) {
            return redirect()->route('register');
        }

        User::create([
            'last_name_kana'   => $inputs['last_name_kana'],
            'first_name_kana'  => $inputs['first_name_kana'],
            'last_name_kanji'  => $inputs['last_name_kanji'],
            'first_name_kanji' => $inputs['first_name_kanji'],
            'email'            => $inputs['email'],
            'password'         => Hash::make($inputs['password']),
            'role'             => User::ROLE_USER,
        ]);

        // セッション削除
        $request->session()->forget('register_inputs');

        return redirect()->route('register.complete');
    }

    // 完了画面
    public function complete()
    {
        return view('auth.register_complete');
    }
}
