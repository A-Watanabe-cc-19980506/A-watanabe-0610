<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    /**
     * バリテーション
     */
    public function rules(): array
    {
        return[
            'last_name_kana' => 'required|max:30|regex:/^[ア-ン゛゜ァ-ォャ-ョー]+$/u',
            'first_name_kana' => 'required|max:30|regex:/^[ア-ン゛゜ァ-ォャ-ョー]+$/u',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email' => 'required|email|unique:users',
            'password' => 'required|between:7,50',
        ];
    }
        public function messages()
    {
    return [
        'last_name_kana.required' => 'セイは必ず入力してください。',
        'last_name_kana.max' => 'セイは30文字以内で入力してください。',
        'first_name_kana.required' => 'メイは必ず入力してください。',
        'first_name_kana.max' => 'メイは30文字以内で入力してください。',
        'last_name_kanji.required' => '姓は必ず入力してください。',
        'last_name_kanji.max' => '姓は30文字以内で入力してください。',
        'first_name_kanji.required' => '名は必ず入力してください。',
        'first_name_kanji.max' => '名は30文字以内で入力してください。',
        'email.required' => 'メールアドレスは必ず入力してください。',
        'email.unique' => 'このメールアドレスはすでに使用されています。',
        'password.required' => 'パスワードは必ず入力してください。',
        'password.between' => 'パスワードは7~50文字で入力してください。',
        ];
        }

}