<?php

namespace App\Http\Requests;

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
    public function rules(): array
    {
        // storeとupdateでの共通ルール
        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'digits_between:1,9'],
        ];

        // storeのみ追加するルール
        if ($this->routeIs('admin.products.store')) {
            $rules['category_id'] = ['required', 'exists:categories,id'];
            $rules['image_path'] = ['required', 'image'];
        }

        return $rules;
    }

    /**
     * バリデーションエラーメッセージの定義
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'category_id.required'  => 'カテゴリIDは必ず入力してください。',
            'category_id.exists'  => '存在しないカテゴリです。',

            'name.required'  => '商品名は必ず入力してください。',
            'name.max'       => '商品名は255文字以内で入力してください。',

            'price.required' => '価格は必ず入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',

            'image_path.required' => '商品画像は必ず入力してください。',
            'image_path.image'    => '商品画像は画像ファイルを選択してください。',
        ];
    }
}
