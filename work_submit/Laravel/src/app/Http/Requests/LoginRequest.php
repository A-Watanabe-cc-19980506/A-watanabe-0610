<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true; // 認可チェックが不要な場合は true
    }

    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => '入力された情報に誤りがあります。',
             'email.email' => '入力された情報に誤りがあります。',
            'password.required' => '入力された情報に誤りがあります。',
        ];
    }
}
