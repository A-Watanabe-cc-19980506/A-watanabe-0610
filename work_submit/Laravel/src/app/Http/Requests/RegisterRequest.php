<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'last_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'], // セイ（全角カタカナ）
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'], // メイ（全角カタカナ）
            'last_name_kanji'      => ['required', 'max:30'], // 姓
            'first_name_kanji'      => ['required', 'max:30'], // 名
            'email'    => ['required', 'unique:users,email'], // メールアドレス
            'password' => ['required', 'min:7', 'max:50'], // パスワード
        ];
    }

    public function messages(): array
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに登録されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ];
    }

     public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $email = $this->input('email');

            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $validator->errors()->add(
                    'email',
                    'ご入力いただいた' . $email . 'は正しいメールアドレス形式ではありません。'
                );
            }
        });
    }

}
