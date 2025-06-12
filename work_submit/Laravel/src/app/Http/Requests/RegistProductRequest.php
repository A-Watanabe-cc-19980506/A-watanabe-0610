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
    public function attributes()
    {
        return [
            'category_id' => 'カテゴリID',
            'name' => '商品名',
            'price' => '価格',
            'image_path' => '商品画像',
        ];
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if ($this->routeIs('admin.products.store') || $this->routeIs('admin.products.update')) {
            return [
                'category_id' => ['required', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'min:0', 'max:999999999', 'integer'],
                'image_path' => ['required'],
            ];
        }
        return [];
    }
    protected function getRedirectUrl()
    {
        if ($this->routeIs('admin.products.store')) {
            return Route('admin.products.create');
        }
        if ($this->routeIs('admin.products.update')) {
            return URL(url()->previous());
        }
    }
}