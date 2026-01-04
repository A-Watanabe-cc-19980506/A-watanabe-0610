<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    // 入力画面（GET）
    public function index()
    {
        return view('user.register');
    }

    // 確認画面
    public function confirm(Request $request)
    {
        $validated = $request->validate($this->rules());
        return view('user.register_confirm', ['inputs' => $validated]);
    }

    // 戻る処理
    public function back(Request $request)
    {
        return redirect()->route('register.index')
            ->withInput($request->except(['_token', 'password']));
    }

    // 完了処理
    public function complete(Request $request)
    {
        $validated = $request->validate($this->rules());

        // データ登録
        User::create([
            'last_name_kana'   => $validated['last_name_kana'],
            'first_name_kana'  => $validated['first_name_kana'],
            'last_name_kanji'  => $validated['last_name_kanji'],
            'first_name_kanji' => $validated['first_name_kanji'],
            'email'            => $validated['email'],
            'password'         => bcrypt($validated['password']),
            'role'             => User::ROLE_USER, // 一般ユーザー
        ]);

        return view('user.register_complete');
    }

    // バリデーションルールをまとめる
    private function rules()
    {
        return [
            'last_name_kana'   => ['required', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],
            'first_name_kana'  => ['required', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],
            'last_name_kanji'  => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'min:7', 'max:50'],
        ];
    }
}
