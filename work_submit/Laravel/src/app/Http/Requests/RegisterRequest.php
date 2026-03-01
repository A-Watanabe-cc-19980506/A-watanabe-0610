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
            'kana_surname'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'kana_name'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'surname'=>['required','max:30'],
            'name'=>['required','max:30'],
            'email'=>['required','email','unique:users,email'],
            'password'=>['required','min:7','max:50'],
        ];
    }
    public function messages()
    {
        return [
            'kana_surname.required' => 'カナ姓は必ず入力してください。',
            'kana_surname.max'      => 'カナ姓は30文字以内で入力してください。',
            'kana_surname.regex'    => 'カナ姓は全角カタカナで入力してください。',

            'kana_name.required' => 'カナ名は必ず入力してください。',
            'kana_name.max'      => 'カナ名は30文字以内で入力してください。',
            'kana_name.regex'    => 'カナ名は全角カタカナで入力してください。',

            'surname.required' => '姓は必ず入力してください。',
            'surname.max'      => '姓は30文字以内で入力してください。',

            'name.required' => '名は必ず入力してください。',
            'name.max'      => '名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必ず入力してください。。',
            'email.email'    => 'ご入力いただいた内容は正しいメールアドレス形式ではありません。',
            'email.unique'   => 'このメールアドレスはすでに使用されています。',

            'password.required' => 'パスワードは必ず入力してください。',
            'password.min'      => 'パスワードは7~50文字で入力してください。',
            'password.max'      => 'パスワードは7~50文字で入力してください。',
        ];
    }
}
