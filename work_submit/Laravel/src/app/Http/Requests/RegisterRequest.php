<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'sei' => 'required|max:30',
            'mei' => 'required|max:30',
            'sei_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'mei_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:7|max:50',
        ];
    }

    public function messages()
    {
        return [
            // 必須
            'sei.required' => '姓は必ず入力してください。',
            'mei.required' => '名は必ず入力してください。',
            'sei_kana.required' => 'セイは必ず入力してください。',
            'mei_kana.required' => 'メイは必ず入力してください。',
            'email.required' => 'メールアドレスは必ず入力してください。',
            'password.required' => 'パスワードは必ず入力してください。',

            // 文字数
            'sei.max' => '姓は30文字以内で入力してください。',
            'mei.max' => '名は30文字以内で入力してください。',
            'sei_kana.max' => 'セイは30文字以内で入力してください。',
            'mei_kana.max' => 'メイは30文字以内で入力してください。',

            // カタカナ
            'sei_kana.regex' => 'セイはカタカナで入力してください。',
            'mei_kana.regex' => 'メイはカタカナで入力してください。',

            // メール
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',

            // パスワード
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ];
    }
}