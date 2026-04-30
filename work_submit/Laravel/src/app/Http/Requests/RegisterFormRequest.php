<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterFormRequest extends FormRequest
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
            'last_name_kana' => ['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required','max:30'],
            'first_name_kanji' => ['required','max:30'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','min:7','max:50'],
        ];
    }

    public function messages()
    {
        return [
            'last_name_kana.required' => 'セイは必須です',
            'last_name_kana.regex' => 'セイは全角カタカナで入力してください',
            'last_name_kana.max' => 'セイは30文字以内で入力してください',

            'first_name_kana.required' => 'メイは必須です',
            'first_name_kana.regex' => 'メイは全角カタカナで入力してください',
            'first_name_kana.max' => 'メイは30文字以内で入力してください',
            
            'last_name_kanji.required' => '姓は必須です',
            'last_name_kanji.max' => 'セイは30文字以内で入力してください',
            'first_name_kanji.required' => '名は必須です',   
            'first_name_kanji.max' => 'セイは30文字以内で入力してください',
            
            'email.required' => 'メールアドレスは必須です',
            'email.email' => 'メール形式で入力してください',
            'email.unique' => 'このメールアドレスは既に登録されています',

            'password.required' => 'パスワードは必須です',
            'password.min' => 'パスワードは7~50字で入力してください',
            'password.max' => 'パスワードは7~50字で入力してください',
        ];
    }
}
