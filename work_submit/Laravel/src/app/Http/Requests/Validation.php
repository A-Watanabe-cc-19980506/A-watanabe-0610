<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Validation extends FormRequest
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
            "sei_kana" => ["required", "max:30", "katakana"],
            "mei_kana" => ["required", "max:30", "katakana"],
            "sei_kanji" => ["required", "max:30"],
            "mei_kanji" => ["required", "max:30"],
            "email" => ["required", "email", "unique:users,email"],
            "password" => ["required", "between:7,50"],
        ];
    }

    public function messages()
    {
        return [
            'sei_kana.required' => 'セイは必ず入力してください。',
            'sei_kana.max' => 'セイは:max文字以内で入力してください。',
            'sei_kana.katakana' => '全角カタカナで入力してください。',
            'mei_kana.required' => 'メイは必ず入力してください。',
            'mei_kana.max' => 'メイは:max文字以内で入力してください。',
            'mei_kana.katakana' => '全角カタカナで入力してください。',
            'sei_kanji.required' => '姓は必ず入力してください。',
            'sei_kanji.max' => '姓は:max文字以内で入力してください。',
            'mei_kanji.required' => '名は必ず入力してください。',
            'mei_kanji.max' => '名は:max文字以内で入力してください。',
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
            'password.required' => 'パスワードは必ず入力してください。',
            'password.between' => 'パスワードは7~50文字で入力してください。',
        ];
    }
}