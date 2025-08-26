<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * リクエストを実行できるか判定
     */
    public function authorize()
    {
        return true; // 管理画面なので誰でもOK
    }

    /**
     * バリデーションルール
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'required|image',
        ];
    }

    /**
     * カスタムエラーメッセージ
     */
    public function messages()
    {
        return [
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '値段は必ず入力してください。',
            'price.min' => '価格は1桁から9桁の間で指定してください。',
            'price.max' => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリIDは必ず入力してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'image_path.required'=> '商品画像は必ず入力してください。',
        ];
    }
}