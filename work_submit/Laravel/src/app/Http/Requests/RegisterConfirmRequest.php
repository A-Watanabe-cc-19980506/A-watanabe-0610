<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterConfirmRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'last_name_kana'   => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana'  => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji'  => ['required', 'string', 'max:30'],
            'first_name_kanji' => ['required', 'string', 'max:30'],
            'email'            => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:7', 'max:50'],
        ];
    }

    public function messages()
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください',
            'last_name_kana.regex'    => '全角カタカナで入力してください。',
            'last_name_kana.max'      => 'セイは30文字以内で入力してください',

            'first_name_kana.required' => 'メイは必ず入力してください',
            'first_name_kana.regex'    => '全角カタカナで入力してください。',
            'first_name_kana.max'      => 'メイは30文字以内で入力してください',

            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max'      => '姓は30文字以内で入力してください',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください',

            'email.required' => 'メールアドレスは必須です。',
            'email.email'    => 'メールアドレスの形式が正しくありません。',
            'email.unique'   => 'このメールアドレスはすでに使用されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min'      => 'パスワードは7~50文字で入力してください。',
            'password.max'      => 'パスワードは7~50文字で入力してください。',
        ];
    }
}
