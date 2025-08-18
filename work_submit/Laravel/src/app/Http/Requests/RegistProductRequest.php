<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryidRule;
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
            'category_id' => ['required', new CheckCategoryidRule()],
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
            'image_path' => 'required',
        ];
    }
    public function messages(): array
    {
        return [
            'category_id.required' =>'・カテゴリIDは必ず入力してください。',
            'category_id. new CheckCategoryIdRule()' =>'・存在しないカテゴリです。',
            'name.required' => '・商品名は必ず入力してください。',
            'name.max' => '・商品名は255文字以内で入力してください。',
            'price.required' => '・価格は必ず入力してください。',
            'price.digits_between' => '・価格は1桁から9桁の間で指定してください。',
            'image_path.required' => '・商品画像は必ず入力してください。',
        ];
    }
}
