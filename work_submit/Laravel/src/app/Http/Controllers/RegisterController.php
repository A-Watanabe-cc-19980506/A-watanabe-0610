<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //フォーム表示
    public function showForm(Request $request)
    {
        $old = $request->all();
        return view('register.register', compact('old'));
    }

    //確認画面
    public function confirm(Request $request)
    {
        //バリデーション
        $validated = $request->validate([
            'last_name_kana'   => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana'  => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji'  => ['required', 'string', 'max:30'],
            'first_name_kanji' => ['required', 'string', 'max:30'],
            'email'            => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:7', 'max:50'],
        ], [
            'last_name_kana.required' => 'セイは必ず入力してください',
            'last_name_kana.regex'    => '全角カタカナで入力してください。',
            'last_name_kana.max:30' => 'セイは30文字以内で入力してください',

            'first_name_kana.required' => 'メイは必ず入力してください',
            'first_name_kana.regex'    => '全角カタカナで入力してください。',
            'first_name_kana.max:30' => 'メイは30文字以内で入力してください',

            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max:30' => '姓は30文字以内で入力してください',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max:30' => '名は30文字以内で入力してください',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ]);

        return view('register.confirm', [
            'displayData' => $validated
        ]);
    }


    //登録処理
    public function store(Request $request)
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

        return view('register.complete');
    }
}
