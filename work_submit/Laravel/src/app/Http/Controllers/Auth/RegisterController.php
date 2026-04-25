<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    // 入力画面表示
    public function showRegistrationForm()
    {
        $data = session('form_data', []);
        return view('auth.register', compact('data'));
    }

    // 確認画面
    public function confirm(Request $request)
    {
        // バリデーション
        $request->validate([
            'sei' => 'required|max:30',
            'mei' => 'required|max:30',
            'sei_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'mei_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:7|max:50'
        ], [
            // 必須
            'sei.required' => '姓は必ず入力してください。',
            'mei.required' => '名は必ず入力してください。',
            'sei_kana.required' => 'セイは必ず入力してください。',
            'mei_kana.required' => 'メイは必ず入力してください。',
            'email.required' => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',

            // 文字数
            'sei.max' => '姓は30文字以内で入力してください。',
            'mei.max' => '名は30文字以内で入力してください。',
            'sei_kana.max' => 'セイは30文字以内で入力してください。',
            'mei_kana.max' => 'メイは30文字以内で入力してください。',

            // カタカナ
            'sei_kana.regex' => 'セイはカタカナで入力してください。',
            'mei_kana.regex' => 'メイはカタカナで入力してください。',

            // メール
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',

            // パスワード
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ]);

        session(['form_data' => $request->all()]);

        $data = $request->all();

        return view('auth.confirm', compact('data'));
    }

    // 登録処理
    public function store(Request $request)
    {
        User::create([
            'last_name_kanji' => $request->sei,
            'first_name_kanji' => $request->mei,
            'last_name_kana' => $request->sei_kana,
            'first_name_kana' => $request->mei_kana,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 0
        ]);

        session()->forget('form_data');
        return redirect('/register/complete');
    }

    // 完了画面
    public function complete()
    {
        return view('auth.complete');
    }
}