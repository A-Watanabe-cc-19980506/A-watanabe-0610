<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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

    /**
     * バリデーションルール
     */
    public function rules()
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:7', 'max:50'],
        ];
    }
    
    public function messages()
    {
        return [
            'email.required' => '入力された情報に誤りがあります。',
            'email.email' => '入力された情報に誤りがあります。',
            'password.required' => '入力された情報に誤りがあります。',
            'password.min' => '入力された情報に誤りがあります。',
            'password.max' => '入力された情報に誤りがあります。'
        ];
    }
}
