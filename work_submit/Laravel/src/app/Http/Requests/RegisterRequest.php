<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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

    public function rules(): array
    {
        return [
            'last_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:7', 'max:50'],
        ];
    }
    public function messages()
{
    return [
        'last_name_kana.required' => '姓（カナ）は必ず入力してください。',
        'first_name_kana.required' => '名（カナ）は必ず入力してください。',
        'last_name_kanji.required' => '姓は必ず入力してください。',
        'first_name_kanji.required' => '名は必ず入力してください。',
        'email.required' => 'メールアドレスは必須です。',
        'email.email' => '正しいメールアドレス形式で入力してください。',
        'email.unique' => 'このメールアドレスはすでに使用されています。',
        'password.required' => 'パスワードは必須です。',
        'password.min' => 'パスワードは7文字以上で入力してください。',
    ];
}
}
