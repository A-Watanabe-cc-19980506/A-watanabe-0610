<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // セイ（カナ）
            'last_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',

            // メイ（カナ）
            'first_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',

            // 姓（漢字）
            'last_name_kanji' => 'required|max:30',

            // 名（漢字）
            'first_name_kanji' => 'required|max:30',

            // メールアドレス
            'email' => 'required|email|unique:users,email',

            // パスワード
            'password' => 'required|min:7|max:50',
        ];
    }

    public function messages()
    {
        return [
            // セイ（カナ）
            'last_name_kana.required' => 'セイは必須項目です。',
            'last_name_kana.max'      => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex'    => 'セイは全角カタカナで入力してください。',

            // メイ（カナ）
            'first_name_kana.required' => 'メイは必須項目です。',
            'first_name_kana.max'      => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex'    => 'メイは全角カタカナで入力してください。',

            // 姓（漢字）
            'last_name_kanji.required' => '姓は必須項目です。',
            'last_name_kanji.max'      => '姓は30文字以内で入力してください。',

            // 名（漢字）
            'first_name_kanji.required' => '名は必須項目です。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください。',

            // メールアドレス
            'email.required' => 'メールアドレスは必須項目です。',
            'email.email'    => '正しいメールアドレス形式で入力してください。',
            'email.unique'   => 'このメールアドレスは既に登録されています。',

            // パスワード
            'password.required'  => 'パスワードは必須項目です。',
            'password.min'       => 'パスワードは7文字以上で入力してください。',
            'password.max'       => 'パスワードは50文字以内で入力してください。',
        ];
    }
}
