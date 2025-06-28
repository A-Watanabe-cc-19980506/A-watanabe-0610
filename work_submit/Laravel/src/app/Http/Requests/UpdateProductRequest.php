<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check() && Auth::user()->role == 1;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'        => 'required|string|max:100',
            'price'       => 'required|integer|digits_between:1,9',
            'category_id' => 'required|exists:categories,id',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => '商品名は必ず入力してください。',
            'name.string' => '商品名は文字列で入力してください。',
            'name.max' => '商品名は100文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は整数で入力してください。',
            'price.digits_between' => '価格は1から9桁の整数で入力してください。',
            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists' => '選択されたカテゴリは存在しません。',
        ];
    }
}
