<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CheckCategoryIdRule;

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
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => '・商品名は必ず入力してください。',
            'name.max' => '・商品名は255文字以内で入力してください。',
            'price.required' => '・価格は必ず入力してください。',
            'price.digits_between' => '・価格は1桁から9桁の間で指定してください。',
        ];
    }
}
