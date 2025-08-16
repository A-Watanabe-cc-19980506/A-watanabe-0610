<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|max:255',
            'price'       => 'required|min:0|max:999999999',
            'image_path'  => 'required|image|max:2048',
        ];
    }
    public function messages(): array {
        return [
            'category_id.required' => 'カテゴリIDは必ず入力してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'name.required'      => '商品名は必ず入力してください。',
            'name.max'           => '商品名は255文字以内で入力してください。',
            'price.required'     => '価格は必ず入力してください。',
            'image_path.required'=> '商品画像は必ず入力してください。',
            'price.max'          => '価格は1桁から9桁の間で指定してください。',
            'price.min'          => '価格は1桁から9桁の間で指定してください。',
        ];
    }
}
