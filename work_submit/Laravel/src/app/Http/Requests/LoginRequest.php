<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // 誰でも使えるように true
    public function authorize(): bool
    {
        return true;
    }

    // バリデーションルール
    public function rules(): array
    {
        return [
            'email'    => ['required'],
            'password' => ['required'],
        ];
    }

    // エラーメッセージ
    public function messages(): array
    {
        return [
            'email.required'    => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
        ];
    }
}