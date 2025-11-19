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
     * バリデーションルール
     */
    public function rules()
    {
        // 新規登録（POST）の時だけ image_path を必須にする
        $imageRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'category_id' => ['required', new CheckCategoryIdRule()],
            'name'        => 'required|max:255',
            'price'       => 'required|digits_between:1,9',
            'image_path'  => $imageRule,
        ];
    }

    /**
     * バリデーションメッセージ
     */
    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'name.required'        => '商品名は必ず入力してください。',
            'name.max'             => '商品名は255文字以内で入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.digits_between' => '価格は1〜9桁の数値で入力してください。',
            'image_path.required'  => '商品画像は必ず選択してください。（新規登録時）',
        ];
    }
}
