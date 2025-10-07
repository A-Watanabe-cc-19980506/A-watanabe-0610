<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Product;

class StoreProductRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'max:255'],
            'price' => ['required', 'integer', 'min:1', 'max:999999999'],
            'image_path' => ['required', 'image'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は数値で入力してください。',
            'price.min' => '価格は1桁から9桁の間で指定してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'image_path.required' => '商品画像は必ず選択してください。',
            'image_path.image' => '画像ファイルをアップロードしてください。',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $exists = Product::where('name', $this->input('name'))
                ->where('price', $this->input('price'))
                ->exists();

            if ($exists) {
                $validator->errors()->add('price', '商品名と価格が同じ商品があります。');
            }
        });
    }
}
