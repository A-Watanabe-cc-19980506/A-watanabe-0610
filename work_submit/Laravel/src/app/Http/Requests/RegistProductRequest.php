<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistProductRequest extends FormRequest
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
            'product_name' => 'required|string|max:255',
            'price' => 'required|integer|min:0|max:999999999',
            'image_path' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => '・カテゴリーは必ず入力してください。',
            'category_id.exists' => '・存在しないカテゴリです。',
            'product_name.required' => '・商品名は必ず入力してください。',
            'product_name.max' => '・商品名は255文字以内で入力してください',
            'price.required' => '・価格は必ず入力してください。',
            'price.digits_between' => '・価格は1桁以上9桁以下で入力してください。',
            'image_path.required' => '・商品画像は必ず入力してください。',

        ];
    }
}
