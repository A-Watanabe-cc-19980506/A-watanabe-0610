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
            'category_id' => ['required', 'exists:categories, id'],
            'name' => ['required', 'max:255'],
            'price' => ['required', 'integer', 'max:999999999', 'min:1'],
            'image_path' => ['required'],
        ];
    }
}
