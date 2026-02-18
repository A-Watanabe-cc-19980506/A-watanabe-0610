<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductsRequest extends FormRequest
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
            'category_id' => ['required'],
            'name' => ['required','max:255'],
            'price' => ['required','integer','digits_between:1,9'],
            'image_path' => ['required','image'],
        ];
    }

    public function messages()
    {
        return[
            // カテゴリー
            'category_id.requied' => 'カテゴリーを選択してください。',

            // 商品名
            'name.required' => "商品名は必ず入力してください。",
            'name.max' => '商品名は255文字以内で入力してください。',

            // 価格
            'price.required' => '商品価格を入力してください。',
            'price.integer' => '商品価格は数値で入力してください。',
            'price.digits_between' => '商品価格は1~9桁で入力してください。',

            // 画像
            'image_path.required' => '商品画像を選択してください。',
            'image_path.imge' => '画像ファイルを選択してください。',
        ]; 
    }
}
