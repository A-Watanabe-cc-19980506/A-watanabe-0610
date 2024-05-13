<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmUserRequest extends FormRequest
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

            // セイ:必須、最大30文字、全角カタカナであること
            // メイ:必須、最大30文字、全角カタカナであること
            // 姓:必須、最大30文字
            // 名:必須、最大30文字
            // メールアドレス:必須、メール形式、重複するメールアドレスが登録されていないこと
            // パスワード:必須、7文字以上50文字以内であること

            'last_name_kana' => 'required|max:30|regex:/\A[ァ-ヴー]+\z/u',
            'first_name_kana' => 'required|max:30|regex:/\A[ァ-ヴー]+\z/u',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:7|max:50'
        ];
    }

    public function messages()
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',

            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',

            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',

            'password.required' => 'パスワードは必ず入力してください。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',

        ];
    }
}
