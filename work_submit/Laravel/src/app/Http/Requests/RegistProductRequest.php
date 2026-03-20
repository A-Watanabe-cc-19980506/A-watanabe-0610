<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;

class RegistProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        return [
            'category_id'  => ['required', new CheckCategoryIdRule()],
            'product_name' => 'required|max:255',
            'price'        => [
                'required',
                'digits_between:1,9',
                'regex:/^(0|[1-9][0-9]*)$/'
            ],
            'image_path'   => 'required|image',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'   => '・カテゴリは必ず入力してください。',
            'product_name.required'  => '・商品名は必ず入力してください。',
            'product_name.max'       => '・商品名は255文字以内で入力してください。',
            'price.required'         => '・価格は必ず入力してください。',
            'price.digits_between'   => '・価格は1桁から9桁の間で指定してください。',
            'price.regex'            => '・価格は先頭に0をつけずに入力してください。',
            'image_path.required'    => '・商品画像は必ず入力してください。',
            'image_path.image'       => '・商品画像は画像ファイルを選択してください。',
        ];
    }
}
