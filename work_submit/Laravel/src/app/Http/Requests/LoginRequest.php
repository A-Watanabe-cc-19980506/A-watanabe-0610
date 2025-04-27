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
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => 'required|unique:users,email|email',
            'password' => 'required'
        ];
    }
    public function messages(): array
    {
        return [
          'email.required' => 'メールアドレスは必須です。',
          'email.unique' => '入力された情報に誤りがあります。',
          'password.required'  => 'パスワードは必須です。',
        ];
    }
}
