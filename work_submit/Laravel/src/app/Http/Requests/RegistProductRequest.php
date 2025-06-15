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
        // $id = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'nullable|image|max:2048',
        ];
    }

    // エラーメッセージ
    public function messages()
    {
        return [
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.max'            => '価格は1桁から9桁の間で指定してください。',
            'price.min'            => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'image_path.image'     => '商品画像は画像ファイルを指定してください。',
        ];
    }
}