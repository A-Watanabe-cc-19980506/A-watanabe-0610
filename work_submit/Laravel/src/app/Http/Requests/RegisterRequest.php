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
            'sei' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'mei' => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name' => 'required|max:30',
            'first_name' => 'required|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:7|max:50',
        ];
    }
    public function messages()
    {
    return [
        'sei.regex' => '全角カタカナで入力してください。',
        'mei.regex' => '全角カタカナで入力してください。',
        'sei.required' => 'セイは必ず入力してください。',
        'mei.required' => 'メイは必ず入力してください。',
        'sei.max' => 'セイは30文字以内で入力してください。',
        'mei.max' => 'メイは30文字以内で入力してください。',
        'last_name.max' => '姓は30文字以内で入力してください。',
        'first_name.max' => '名は30文字以内で入力してください。',
        'last_name.required' => '姓は必ず入力してください。',
        'first_name.required' => '名は必ず入力してください。',
        'email.required' => 'メールアドレスは必ず入力してください。',
        'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
        'email.unique' => 'このメールアドレスはすでに使用されています。',
        'password.required' => 'パスワードは必ず入力してください。',
        'password.min' => 'パスワードは7~50文字で入力してください。',
        'password.max' => 'パスワードは7~50文字で入力してください。',

    ];
    }
}
