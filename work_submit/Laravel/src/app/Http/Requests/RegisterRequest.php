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
            'email'    => ['required', 'email', 'unique:users,email'], // メールアドレス
            'password' => ['required', 'min:7', 'max:50'], // パスワード
        ];
    }

    public function messages(): array
    {
        return [
            'last_name_kana.required' => 'セイは必須です。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required' => 'メイは必須です。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required' => '姓は必須です。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必須です。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => '有効なメールアドレス形式で入力してください。',
            'email.unique' => 'このメールアドレスはすでに登録されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min' => 'パスワードは7文字以上で入力してください。',
            'password.max' => 'パスワードは50文字以内で入力してください。',
        ];
    }
}
