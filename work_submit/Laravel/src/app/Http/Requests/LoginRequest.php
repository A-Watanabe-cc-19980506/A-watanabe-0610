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
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルールの定義
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];
    }

    /**
     * バリデーションエラーメッセージの定義
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            // メールアドレス
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email'    => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',

            // パスワード
            'password.required' => 'パスワードは必ず入力してください。',
        ];
    }
}
