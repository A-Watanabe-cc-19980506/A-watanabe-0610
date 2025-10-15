<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // パスワードハッシュ用

class RegisterController extends Controller
{
    // 会員登録入力画面
    public function showForm()
    {
        return view('user.register'); 
    }

    // 確認画面（バリデーション含む）
    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana'   => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'first_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name_kanji'  => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'min:7', 'max:50'],
        ], [
            // カスタムエラーメッセージ
            'last_name_kana.required'   => 'セイは必ず入力してください。',
            'last_name_kana.max'        => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex'      => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required'  => 'メイは必ず入力してください。',
            'first_name_kana.max'       => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex'     => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required'  => '姓は必ず入力してください。',
            'last_name_kanji.max'       => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください。',

            'email.required'            => 'メールアドレスは必ず入力してください。',
            'email.email'               => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique'              => 'このメールアドレスはすでに使用されています。',

            'password.required'         => 'パスワードは必ず入力してください。',
            'password.min'              => 'パスワードは7~50文字で入力してください。',
            'password.max'              => 'パスワードは7~50文字で入力してください。',
        ]);

        // バリデーションOKなら確認画面へ
        return view('user.confirm', [
            'request' => (object)$validated
        ]);
    }

    public function complete(Request $request)
    {
        // Userテーブルに保存（roleは一般ユーザーに設定）
        User::create([
            'last_name_kana'   => $request->last_name_kana,
            'first_name_kana'  => $request->first_name_kana,
            'last_name_kanji'  => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'role'             => User::ROLE_USER, // 定数を使用
        ]);

        // 完了画面を表示
        return view('user.complete');
    }

    // 戻るボタン押下時、入力値保持の状態で入力画面に戻る
    public function back(Request $request)
    {
        return redirect()
            ->route('register.show')
            ->withInput(); // ← old() に値を渡す
    }
}
