<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],

            'category' => ['required', 'string', 'max:255'],

            'price' => ['required', 'numeric', 'digits_between:1,9'],

            'image_path' => ['required', 'image'],
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists'   => '存在しないカテゴリです。',

            'name.required' => '商品名は必ず入力してください。',
            'name.max'      => '商品名は255文字以内で入力してください。',

            'price.required' => '商品価格を入力してください。',
            'price.numeric'  => '商品価格は数値で入力してください。',
            'price.digits_between' => '商品価格は1〜9桁で入力してください。',

            'image_path.required' => '商品画像を選択してください。',
            'image_path.image'    => '画像ファイルを選択してください。',
        ];
    }
}