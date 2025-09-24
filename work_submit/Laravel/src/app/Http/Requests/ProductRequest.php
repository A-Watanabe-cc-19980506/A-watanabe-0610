<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 管理者だけが利用できる想定なので true でOK
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                Rule::exists('categories', 'id'), // 存在するカテゴリのみ
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'price' => [
                'required',
                'numeric',
                'digits_between:1,9', // 1桁～9桁の数値
            ],
            'image' => [
                'required',
                'image', // jpeg, png, bmp, gif, svg, webp に対応
                'max:2048', // 2MBまで（課題に明記なければ慣例的に追加）
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.numeric'        => '価格は数値で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',
            'image.required'       => '商品画像は必ず選択してください。',
            'image.image'          => '商品画像は画像ファイルを選択してください。',
            'image.max'            => '商品画像は2MB以下のファイルを選択してください。',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'カテゴリ',
            'name'        => '商品名',
            'price'       => '価格',
            'image'       => '商品画像',
            'description' => '商品説明',
        ];
    }
}
