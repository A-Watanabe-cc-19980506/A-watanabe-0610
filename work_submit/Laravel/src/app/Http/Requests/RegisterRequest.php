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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'last_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ンヴー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ンヴー]+$/u'],
            'last_name_kanji' => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'min:7', 'max:50'],
        ];
    }


    public function messages()
    {
        return [
            // エラーメッセージ
            // セイ
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            // メイ
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            // 姓
            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',
            // 名
            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',
            // メール
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            // パスワード
            'password.required' => 'パスワードは必ず入力してください。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ];
    }
}
