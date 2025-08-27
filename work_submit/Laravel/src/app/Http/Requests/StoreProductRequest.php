<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'        => 'required|max:255',
            'price'       => 'required|integer|min:1|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path'  => 'required|image',
        ];
    }

    public function messages()
    {
        return [
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.integer'        => '価格は数値で入力してください。',
            'price.min'            => '価格は1桁から9桁の間で指定してください。',
            'price.max'            => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'image.required'       => '商品画像は必ず選択してください。',
            'image.image'          => '画像ファイルをアップロードしてください。',
        ];
    }
}
