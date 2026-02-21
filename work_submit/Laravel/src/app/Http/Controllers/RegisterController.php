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
        $inputs = $request->all();
        return view('auth.register_confirm', compact('inputs'));
    }

    // 戻る
    public function back(Request $request)
    {
        return redirect()
            ->route('register')
            ->withInput($request->except('password'));
    }

    // 登録処理（POST）
    public function store(UserRegisterRequest $request)
    {
        User::create([
            'last_name_kana'   => $request->last_name_kana,
            'first_name_kana'  => $request->first_name_kana,
            'last_name_kanji'  => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'role'             => 0,
        ]);

        return redirect()->route('register.complete');
    }

    // 完了画面
    public function complete()
    {
        return view('auth.register_complete');
    }
}
