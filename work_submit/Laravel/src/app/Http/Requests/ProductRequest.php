<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'max:255'],
            'price' => ['required', 'digits:9', 'regex:/^[1-9][0-9]{8}$/'],
            'image_path' => ['required', 'image'],
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必ず入力してください',
            'category_id.exists' => '存在しないカテゴリです',

            'name.required' => '商品名は必ず入力してください',
            'name.max' => '商品名は255文字以内で入力してください',

            'price.required' => '価格は必ず入力してください',
            'price.digits' => '価格は1桁から9桁の間で指定してください',


            'image_path.required' => '商品画像は必ず入力してください',
            'image_path.image' => '画像ファイルを選択してください',
        ];
    }
}