<?php

namespace App\Http\Requests\Admin\Products;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            // 商品
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'max:255'],
            'price' => ['required', 'numeric', 'min:1', 'max:999999999'],
            'image_path' => ['required', 'image'],


        ];
    }

    public function messages()
    {
        return [
            // カテゴリ

            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists' => '存在しないカテゴリです。',

            // 商品名
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',

            // 値段
            'price.required' => '値段は必ず入力してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
            'price.integer' => '値段は整数で入力してください',
            'price.min' => '価格は1桁から9桁の間で指定してください。',

            // 画像
            'image_path.image' => '画像ファイルを選択してください。',
            'image_path.required' => '商品画像は必ず入力してください。',
        ];
    }
}
