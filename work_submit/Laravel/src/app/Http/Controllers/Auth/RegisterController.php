<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class RegisterController extends Controller
{
     //会員登録フォームの表示
    public function showRegistrationForm(Request $request)
    {
        if ($request->isMethod('post')) {
            session()->flashInput($request->all());
        }
        
        return view('auth.form');
    }

    //確認画面へ
    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana'    => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'first_name_kana'   => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name_kanji'   => ['required', 'string', 'max:30'],
            'first_name_kanji'  => ['required', 'string', 'max:30'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:7', 'max:50'],
        ], [
            'last_name_kana.required'   => 'セイは必ず入力してください。',
            'first_name_kana.required'  => 'メイは必ず入力してください。',
            'last_name_kanji.required'  => '姓は必ず入力してください。',
            'first_name_kanji.required' => '名は必ず入力してください。',
            'email.required'            => 'メールアドレスは必ず入力してください。',
            'password.required'         => 'パスワードは必ず入力してください。',

            'last_name_kana.regex'   => '全角カタカナで入力してください。',
            'first_name_kana.regex'  => '全角カタカナで入力してください。',
            'email.unique'           => 'このメールアドレスはすでに登録されています。',
            'email.email'            => 'メールアドレスの形式が正しくありません。',
            'password.min'           => 'パスワードは7~50文字で入力してください。',
            'password.max'           => 'パスワードは50文字以内で入力してください。',
        ]);

        //確認画面に渡す
        $data = $validated;
        return view('auth.confirm', ['data' => $validated]);
    }

    //登録処理から完了画面へリダイレクト
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana'    => ['required', 'string', 'max:30'],
            'first_name_kana'   => ['required', 'string', 'max:30'],
            'last_name_kanji'   => ['required', 'string', 'max:30'],
            'first_name_kanji'  => ['required', 'string', 'max:30'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:7', 'max:50'],
        ]);

        // ユーザーを保存
        $user = User::create([
            'last_name_kana'    => $validated['last_name_kana'],
            'first_name_kana'   => $validated['first_name_kana'],
            'last_name_kanji'   => $validated['last_name_kanji'],
            'first_name_kanji'  => $validated['first_name_kanji'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => '0',
        ]);

        return redirect()->route('register.complete');

    }

    //完了画面
    public function complete()
    {
        return view('auth.complete');
    }


    public function back(Request $request)
    {
        return redirect()->route('register.form')->withInput();
    }
}
