<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
{
    /**
     * 
     *
     * @return bool
     */
    public function authorize()
    {
        return true; 
    }

    /**
     * 
     *
     * @return array
     */
    public function rules()
    {
        return [
            'last_name_kana'   => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'], 
            'first_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'], 
            'last_name_kanji'  => ['required', 'max:30'],                           
            'first_name_kanji' => ['required', 'max:30'],                           
            'email'            => ['required', 'email', 'max:255', 'unique:users,email'], 
            'password'         => ['required', 'string', 'min:7', 'max:50'],    
        ];
    }

    /**
     * 
     *
     * @return array
     */
    public function messages()
    {
        return [
            'last_name_kana.regex'  => '全角カタカナで入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'email.unique'          => 'このメールアドレスはすでに使用されています。',
            'password.min'          => 'パスワードは7文字以上で入力してください。',
            'password.max'          => 'パスワードは50文字以内で入力してください。',
        ]; 
    }
}