<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // 会員登録画面
    public function index(Request $request)
    {
        // sessionに保存されている入力値を取得
        $data = $request->session()->get('register_input', []);
        return view('register.index', compact('data'));
    }

    // 確認画面
    public function showConfirm(Request $request)
    {
        // バリデーション設定
        $request->validate(
            [
                'last_name_kana'   => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
                'first_name_kana'  => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
                'last_name_kanji'  => 'required|max:30',
                'first_name_kanji' => 'required|max:30',
                'email'            => 'required|email|unique:users,email',
                'password'         => 'required|min:7|max:50',
            ],
            [
                // カタカナ
                'last_name_kana.required'  => 'セイは必須です',
                'last_name_kana.regex'     => 'セイは全角カタカナで入力してください',
                'last_name_kana.max'      => 'セイは30文字以内で入力してください',
                'first_name_kana.required' => 'メイは必須です',
                'first_name_kana.regex'    => 'メイは全角カタカナで入力してください',
                'first_name_kana.max'      => 'メイは30文字以内で入力してください',

                // 漢字
                'last_name_kanji.required'  => '姓は必須です',
                'last_name_kanji.max'      => '姓は30文字以内で入力してください',
                'first_name_kanji.required' => '名は必須です',
                'first_name_kanji.max'      => '名は30文字以内で入力してください',

                // メール
                'email.required' => 'メールアドレスは必須です',
                'email.email'    => 'メールアドレスの形式が正しくありません',
                'email.unique'   => 'このメールアドレスは既に登録されています',

                // パスワード
                'password.required' => 'パスワードは必須です',
                'password.min'      => 'パスワードは7文字以上で入力してください',
                'password.max'      => 'パスワードは50文字以内で入力してください',
            ]
        );
        // 入力値の取得
        $data = $request->all();
        // 入力値をセッションに保存
        $request->session()->put('register_input', $data);
        // 確認画面に表示
        return view('register.confirm', compact('data'));
    }

    // 完了画面
    public function showComplete(Request $request)
    {
        $data = $request->session()->get('register_input');

        // ユーザー登録
        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => 0,
        ]);

        // セッション削除
        $request->session()->forget('register_input');
        return view('register.complete');
    }
}
