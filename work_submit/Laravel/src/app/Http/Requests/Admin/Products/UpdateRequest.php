<?php

namespace App\Http\Requests\Admin\Products;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'name' => ['required', 'max:255'],
            'price' => ['required', 'integer', 'max:999999999', 'min:1'],
        ];
    }

        public function messages()
    {
        return [
            // 商品名
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',

            // 値段
            'price.required' => '値段は必ず入力してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
            'price.integer' => '値段は整数で入力してください',
            'price.min' => '価格は1桁から9桁の間で指定してください。',

        ];
    }
}
