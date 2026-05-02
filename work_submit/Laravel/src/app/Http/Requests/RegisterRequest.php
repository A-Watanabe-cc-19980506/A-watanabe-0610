<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true; 
    }

    public function rules()
    {
        return [
            'last_name_kana'  => 'required|max:30|regex:/^[ァ-ヶー]+$/u', 
            'first_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji'=> 'required|max:30',
            'email'           => 'required|email|unique:users,email', 
            'password'        => 'required|between:7,50',
        ];
    }

    public function messages()
    {
        return [
            'max' => ':attributeは30文字以内で入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'password.between' => 'パスワードは7~50文字で入力してください。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
        ];
    }
    //  attribute定義
    public function attributes()
    {
        return [
            'last_name_kana'   => 'セイ',
            'first_name_kana'  => 'メイ',
            'last_name_kanji'  => '姓',
            'first_name_kanji' => '名',
        ];
    }
}