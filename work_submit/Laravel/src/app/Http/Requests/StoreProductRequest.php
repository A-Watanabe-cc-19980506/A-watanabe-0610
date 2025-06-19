<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|digits_between:1,9',
            'category_id' => 'required|exists:categories,id',
            'image_path'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.integer'        => '価格は整数で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で設定してください。',
            'image_path.required'  => '商品画像は必ず入力してください。',
            'image_path.image'     => '画像ファイルを選択してください。',
            'image_path.mimes'     => 'JPEGまたはPNG画像を選択してください。',
            'image_path.max'       => '画像サイズは2MB以内にしてください。',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'カテゴリ',
            'name'        => '商品名',
            'price'       => '商品価格',
            'image_path'  => '商品画像',
        ];
    }
}
