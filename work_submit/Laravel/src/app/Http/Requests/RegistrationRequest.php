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
        'email.unique' => 'このメールアドレスはすでに使用されています。',
        'password.between' => 'パスワードは7~50文字で入力してください。',
        ];
        }

}