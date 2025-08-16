<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * 会員登録フォーム表示（入力保持対応）
     */
    public function showRegistrationForm(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->flash();
        }
        return view('auth.register');
    }

    /**
     * 入力確認画面
     */
    public function confirm(Request $request)
    {
        $validatedData = $request->validate([
            'last_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'min:7', 'max:50'],
        ], [
            // セイ欄
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max'      => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex'    => '全角カタカナで入力してください。',
            // メイ欄
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max'      => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex'    => '全角カタカナで入力してください。',
            //　姓欄
            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max'      => '姓は30文字以内で入力してください。',
            // 名欄
            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください。',
            //メールアドレス欄
            'email.required'           => 'メールアドレスは必ず入力してください。',
            'email.email'              => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique'             => 'このメールアドレスはすでに使用されています。',

            'password.required'        => 'パスワードは必ず入力してください。',
            'password.min'             => 'パスワードは7~50文字で入力してください。',
            'password.max'             => 'パスワードは7~50文字で入力してください。',

        ]);

        // 確認画面へデータ送信
        return view('auth.register_confirm', ['data' => $validatedData]);
    }

    /**
     * 登録完了処理
     */
    public function complete(Request $request)
    {
        // --- （安全に）受け取る部分だけを抜き出す ---
        $data = $request->only([
            'last_name_kana',
            'first_name_kana',
            'last_name_kanji',
            'first_name_kanji',
            'email',
            'password',
        ]);

        // パスワードのハッシュ化
        $data['password'] = Hash::make($data['password']);

        $data['role'] = 0;

        // 保存
        User::create($data);

        // 完了画面を表示
        return view('auth.register_complete');
    }
}
