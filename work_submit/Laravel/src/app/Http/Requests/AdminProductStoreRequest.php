<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminProductStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:1',
            'image_path'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists'   => '選択されたカテゴリは存在しません。',

            'name.required' => '商品名は必ず入力してください。',
            'name.string'   => '商品名は文字列で入力してください。',
            'name.max'      => '商品名は255文字以内で入力してください。',

            'price.required' => '価格は必ず入力してください。',
            'price.numeric'  => '価格は数値で入力してください。',
            'price.min'      => '価格は1以上で入力してください。',

            'image_path.required' => '商品画像は必ず選択してください。',
            'image_path.image'    => '商品画像は画像ファイルを選択してください。',
            'image_path.mimes'    => '商品画像はjpeg、png、jpg、gif形式でアップロードしてください。',
            'image_path.max'      => '商品画像は2MB以内でアップロードしてください。',
        ];
    }

    public function attributes()
    {
        return [
            'category_id' => 'カテゴリ',
            'name'        => '商品名',
            'price'       => '価格',
            'image_path'  => '商品画像',
        ];
    }
}
