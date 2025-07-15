<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CheckCategoryIdRule;

class ProductRequest extends FormRequest
{
  public function authorize()
  {
    return true; // 認可チェックが不要な場合は true
  }
  public function rules()
  {
    return [
      'category_id' => 'required|exists:categories,id',
      'name' => 'required|max:255',
      'price' => 'required|integer|digits_between:1,9',
      'image_path' => 'required',
    ];
  }
  public function messages()
  {
    return [
      'name.required' => '商品名は必ず入力してください。',
      'name.max' => '商品名は255文字以内で入力してください。',
      'category_id.required' => 'カテゴリは必ず入力してください。',
      'category_id.exists' => 'カテゴリはカテゴリから選択してください。',
      'price.required' => '価格は必ず入力してください。',
      'price.integer' => '価格は整数で入力してください。',
      'price.digits_between' => '価格は1桁以上、9桁以下の整数にしてください。',
      'image_path.required' => '商品画像は必ず入力してください。',
    ];
  }

}