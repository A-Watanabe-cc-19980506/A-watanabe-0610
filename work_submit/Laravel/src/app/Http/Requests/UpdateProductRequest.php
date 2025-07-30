<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:0|max:999999999',
            'image_path'  => 'nullable|image',
        ];
    }
    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は整数で入力してください',
            'price.min' => '価格は1から9桁の整数で入力してください。',
            'price.max' => '価格は1から9桁の整数で入力してください。',
        ];
    }
}
