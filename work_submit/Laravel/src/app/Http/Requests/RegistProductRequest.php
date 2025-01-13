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
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
        ];

        if ($this->isMethod('post')) {
            $rules = array_merge($rules, [
                'category_id' => ['required', new CheckCategoryIdRule()],
                'image_path' => 'required|image|max:2048|mimes:jpeg,png,jpg,gif',
            ]);
        }
    
        return $rules;
    }

    public function messages()
    {
        return [
            // category_id
            "category_id.required" => "カテゴリは必ず入力してください。",
            // name
            "name.required" => "商品名は必ず入力してください。",
            'name.max' => '商品名は255文字以内で入力してください。',
            // price
            "price.required" => "価格は必ず入力してください。",
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',
            // image_path
            "image_path.required" => "商品画像は必ず入力してください。",
            'image_path.image' => '商品画像は画像形式である必要があります。',
        ];
    }
}
