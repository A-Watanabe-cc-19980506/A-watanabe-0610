<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //登録画面
    public function register(Request $request)
    {
        if ($request->isMethod('post')) {
            return redirect()->route('register')->withInput();
        }
        return view('user.register');
    }
    public function confirm(Request $request)
    {
        //確認画面
        $validated = $request->validate([
            'last_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name_kanji' => ['required', 'string', 'max:30'],
            'first_name_kanji' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'between:7,50'],
        ], [
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'email.email' => 'メールアドレスを入力してください。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
            'password.between' => 'パスワードは7~50文字で入力してください。',
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'last_name_kanji.required' => '姓は必ず入力してください。',
            'first_name_kanji.required' => '名は必ず入力してください。',
            'email.required' => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',
        ]);

        return view('user.confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = $request->only([
            'last_name_kana',
            'first_name_kana',
            'last_name_kanji',
            'first_name_kanji',
            'email',
            'password',
        ]);

        $data['password'] = Hash::make($data['password']);

        $data['role'] = User::ROLE_USER;

        User::create($data);

        return view('user.complete');
    }
}
