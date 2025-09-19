<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email'    => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'password.required' => 'パスワードは必ず入力してください。',
        ];
    }
}