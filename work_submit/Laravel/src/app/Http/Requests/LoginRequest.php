<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *バリデーションルール
     * @return array
     */
    public function rules()
    {
        return[
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];
    }

    /**
     *項目名
     * @return array
     */
    public function attributes()
    {
        return[
            'email' => 'メールアドレス',
            'password' => 'パスワード',
        ];
    }

    /**
     *バリデーションメッセージ
     * @return array
     */
    public function messages()
    {
        return[
            'email.required' => ':attributeは必ず入力してください。',
            'email.email' => 'ご入力いただいた:attributeは正しい:attribute形式ではありません。',
            'password.required' => ':attributeは必ず入力してください。',
        ];
    }
}

