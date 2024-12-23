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
     *バリデーションルール
     * @return array
     */
    public function rules()
    {
        return[
            'category_id' => ['required', new CheckCategoryIdRule()],
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
            'image_path' => 'required',
        ];
    }
    
    /**
     * 項目名
     *
     * @return array
     */
    public function attributes()
    {
        return[
            'category_id' => 'カテゴリ',
            'name' => '商品名',
            'price' => '商品価格',
            'image_path' => '商品画像',
        ];
    }

    /**
     * バリデーションメッセージ
     *
     * @return array
     */
    public function messages(){
        return[
            'category_id.required' => '・:attributeは必ず入力してください。',
            'name.required' => '・:attributeは必ず入力してください。',
            'name.max' => '・:attributeは255文字以内で入力してください。',
            'price.required' => '・:attributeは必ず入力してください。',
            'price.digits_between' => '・:attributeは1桁から9桁の間で指定してください。',
            'image_path.required' => '・:attributeは必ず入力してください。',
        ];
    }
}
