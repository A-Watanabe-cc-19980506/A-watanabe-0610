<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;

class loginCheckRequest extends FormRequest
{
    public function authorize():bool
        {
            return true;
        }
    public function rules()
    {
        return[
            'email' => 'required|string|email',
            'password' => 'required|string|min:7|max:50',
        ];
    }
    public function messages(): array
    {
        return [
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.string' => '文字列で入力してください。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'password.required' => 'パスワードは必ず入力してください。',
            'password.string' => '文字列で入力してください。',
            'password.min' => 'パスワードは7〜50文字でで入力してください。',
            'password.max' => 'パスワードは7〜50文字でで入力してください。',
        ];
    }
}