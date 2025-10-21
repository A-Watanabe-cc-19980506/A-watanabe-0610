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
        return [
            'category_id' => ['required', new CheckCategoryIdRule()],
            'name' => 'required|max:255',
            'price' => 'required|digits_between:1,9',
            'image_path' => 'required',
        ];
    }
    
    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必須です。',
            'category_id.exists'   => '存在するカテゴリを選択してください。',
            'name.required'        => '商品名は必須です。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '商品価格は必須です。',
            'price.digits_between' => '商品価格は1～9桁の数値で入力してください。',
            'image.required'       => '商品画像は必須です。',
            'image.image'          => '商品画像は画像ファイルを選択してください。',
        ];
    }
}