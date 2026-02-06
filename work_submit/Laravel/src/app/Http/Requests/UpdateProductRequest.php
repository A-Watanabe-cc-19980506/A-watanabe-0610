<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'max:255'],
            'price' => ['required', 'regex:/^[1-9][0-9]{0,8}$/'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '商品名は必ず入力してください',
            'name.max' => '商品名は255文字以内で入力してください',

            'price.required' => '価格は必ず入力してください',
            'price.regex' => '価格は1桁から9桁の間で指定してください',

        ];
    }
}
