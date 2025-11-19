<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // 新規登録（POST）は画像必須
        // 更新（PUT/PATCH）は画像任意
        $imageRule = $this->isMethod('post')
            ? 'required|image|max:2048'
            : 'nullable|image|max:2048';

        return [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|digits_between:1,9',
            'category_id' => 'required|exists:categories,id',
            'image_path' => $imageRule,
            'text' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は数値で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'image_path.required' => '画像は必ずアップロードしてください。（新規登録時）',
            'image_path.image' => '画像ファイルを選択してください。',
            'image_path.max' => '画像サイズは2MB以内でアップロードしてください。',
            'text.max' => '商品説明は1000文字以内で入力してください。',
        ];
    }
}
