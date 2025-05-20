<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // バリデーションルール
    public function rules(): array
    {
        return [
            'last_name_kana'    => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'first_name_kana'   => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name_kanji'   => ['required', 'string', 'max:30'],
            'first_name_kanji'  => ['required', 'string', 'max:30'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:7', 'max:50'],
        ];
    }

    // エラーメッセージ
    public function messages(): array
    {
        return [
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
        ];
    }
}
