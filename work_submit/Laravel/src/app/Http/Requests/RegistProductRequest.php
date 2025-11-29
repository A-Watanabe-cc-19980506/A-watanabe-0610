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
        $rules = [
      'category_id' => 'required|exists:categories,id',
            'name'  => 'required|max:255',
            'price' => 'required|integer|digits_between:1,9',
        ];

    if ($this->isMethod('post')) {
        $rules['image'] = 'required|image';
    } else { 
        $rules['image'] = 'nullable|image';
    }

    return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => '•　商品名は必ず入力してください。',
            'price.required' => '•　価格は必ず入力してください。',
            'image.required' => '•　商品画像は必ず入力してください。',
            'category_id.exists'   => '•　存在しないカテゴリです。', 
            'price.digits_between'   => '•　価格は1桁から9桁の間で指定してください。',
        ];
    }
}