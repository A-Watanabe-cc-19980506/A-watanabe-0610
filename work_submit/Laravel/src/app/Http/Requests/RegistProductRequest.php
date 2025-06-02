<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Route;
use function PHPUnit\Framework\returnArgument;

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
    public function rules()
    {
        if ($this->routeIs('admin.product.add_table') || $this->routeIs('admin.product.update')) {
            return [
                'category_id' => ['required', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'min:0', 'max:999999999'],
                'image_path' => ['required'],
            ];
        }
        return [];
    }
    public function messages()
    {
        if ($this->routeIs('admin.product.add_table') || $this->routeIs('admin.product.update')) {
            return [
                'category_id.required' => 'カテゴリIDは必ず入力してください。',
                'category_id.exists' => '存在しないカテゴリです。',
                'name.required' => '商品名は必ず入力してください。',
                'name.max' => '商品名は255文字以内で入力してください。',
                'price.required' => '価格は必ず入力してください。',
                'price.max' => '価格は1桁から9桁の間で指定してください。',
                'price.min' => '価格は1桁から9桁の間で指定してください。',
                'image_path.required' => '商品画像は必ず入力してください。'
            ];
        }
        return [];
    }
    protected function getRedirectUrl()
    {
        if ($this->routeIs('admin.product.add_table')) {
            return Route('admin.product.add');
        }
        if ($this->routeIs('admin.product.update')) {
            return URL(url()->previous());
        }
    }
}