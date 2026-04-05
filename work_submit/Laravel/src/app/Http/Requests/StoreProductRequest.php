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
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image',
            'description' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'image.required' => '商品画像は必ず入力してください。',
            'image.image' => '画像ファイルをアップロードしてください。',
        ];
    }
}
