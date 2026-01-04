<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\DupEmailRule;

class RegistUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'last_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name' => ['required', 'max:30'],
            'first_name' => ['required', 'max:30'],
            'email' => ['required', 'email', new DupEmailRule()],
            'password' => ['required', 'string', 'min:7', 'max:50'],
        ];
    }

    public function messages()
    {
        return [
            'last_name_kana.required' => '姓（カナ）は必須です。',
            'last_name_kana.max' => '姓（カナ）は30文字以内で入力してください。',
            'last_name_kana.regex' => '姓（カナ）は全角カタカナで入力してください。',
            'first_name_kana.required' => '名（カナ）は必須です。',
            'first_name_kana.max' => '名（カナ）は30文字以内で入力してください。',
            'first_name_kana.regex' => '名（カナ）は全角カタカナで入力してください。',
            'last_name.required' => '姓は必須です。',
            'last_name.max' => '姓は30文字以内で入力してください。',
            'first_name.required' => '名は必須です。',
            'first_name.max' => '名は30文字以内で入力してください。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'password.required' => 'パスワードは必須です。',
            'password.min' => 'パスワードは7文字以上で入力してください。',
            'password.max' => 'パスワードは50文字以内で入力してください。',
        ];
    }
}

