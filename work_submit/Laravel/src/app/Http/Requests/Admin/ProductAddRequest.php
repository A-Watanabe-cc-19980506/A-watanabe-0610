<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductAddRequest extends FormRequest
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

        // カテゴリ:必須、存在するカテゴリであること

        // 商品名:必須、最大255文字

        // 商品価格:必須、1 9桁の数値

        // 商品画像:必須
        return [
            // 'category_id' => ['required', 'exists:categories, id'],
            'name' => ['required', 'max:255'],
            'price' => ['required', 'integer', 'max:999999999', 'min:1'],
            'image_path' => ['required'],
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
            'price.max' => '値段は9桁以内で入力してください。',
            'price.integer' => '値段は整数で入力してください',

            // 画像
            'price.min' => '値段は1桁以上で入力してください。',

            // 説明文
            'form_content.required' => '説明文は必ず入力してください。',
            'form_content.max' => '商品名は255文字以内で入力してください。',
            'form_content.min' => '商品名は1文字以上で入力してください。',
        ];
    }
}
