<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    /**
     * バリテーション
     */
    public function rules(): array
    {
        return[
            'email' => 'required|email',
            'password' => 'required|between:7,50',
        ];
    }
    public function messages()
    {
        return [
            'email.required' => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',
            'password.between' => 'パスワードは7~50文字で入力してください。',
        ];
    }
}