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
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.integer'        => '価格は整数で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で設定してください。',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'        => '商品名',
            'price'       => '商品価格',
        ];
    }
}
