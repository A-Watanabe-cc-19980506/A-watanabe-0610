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
            'last_name_kana' => ['required','string','max:30','regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required','string','max:30','regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required','string','max:30'],
            'first_name_kanji' => ['required','string','max:30'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','min:7','max:50']
        ];
    }

    public function messages()
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'last_name_kanji.required' => '姓は入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',
            'first_name_kanji.required' => '名は入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',
            'last_name_kanji.regex' => '漢字で入力してください。',
            'first_name_kanji.regex' => '漢字で入力してください。',
            'email.required' => 'メールアドレスを入力してください。',
            'email.email' => 'ご入力いただいた情報は正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスは既に使用されています。',
            'password.required' => 'パスワードを入力してください。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。'
        ];
    }
}
