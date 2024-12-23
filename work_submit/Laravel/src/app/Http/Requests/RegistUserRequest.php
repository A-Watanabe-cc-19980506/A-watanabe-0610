<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistUserRequest extends FormRequest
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
     *バリデーションルール
     * @return array
     */
    public function rules()
    {
        return[
            'last_name_kana' => 'required | max:30 | regex:/^[ア-ン゛゜ァ-ォャ-ョー]+$/u',
            'first_name_kana' =>'required | max:30 | regex:/^[ア-ン゛゜ァ-ォャ-ョー]+$/u',
            'last_name_kanji' => 'required | max:30',
            'first_name_kanji' => 'required | max:30',
            'email' => 'required | max:30 | email | unique:users',
            'password' => 'required | min:7 | max:50'            
        ];
    }

    /**
     * 項目名
     *
     * @return array
     */
    public function attributes()
    {
        return[
            'last_name_kana' => 'セイ',
            'first_name_kana' =>'メイ',
            'last_name_kanji' => '姓',
            'first_name_kanji' => '名',
            'email' => 'メールアドレス',
            'password' => 'パスワード'            
        ];
    }

    /**
     * バリデーションメッセージ
     *
     * @return array
     */
    public function messages(){
        return[
            'last_name_kana.required' => ':attributeは必ず入力してください。',
            'first_name_kana.required' => ':attributeは必ず入力してください。',
            'last_name_kanji.required' => ':attributeは必ず入力してください。',
            'first_name_kanji.required' => ':attributeは必ず入力してください。',
            'email.required' => ':attributeは必ず入力してください。',
            'password.required' => ':attributeは必ず入力してください。',
            'last_name_kana.max' => ':attributeは30文字以内で入力してください。',
            'first_name_kana.max' => ':attributeは30文字以内で入力してください。',
            'last_name_kanji.max' => ':attributeは30文字以内で入力してください。',
            'first_name_kanji.max' => ':attributeは30文字以内で入力してください。',
            'email.max' => ':attributeは30文字以内で入力してください。',
            'password.max' => ':attributeは7~50文字で入力してください。',
            'password.min' => ':attributeは7~50文字で入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'email.email' => 'ご入力いただいた:attributeは正しい:attribute形式ではありません。',
            'email.unique' => 'この:attributeはすでに使用されています。'
        ];
    }
}
