<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'category'    => ['required', 'max:255'],
            'price'       => ['required', 'integer', 'digits_between:1,9'],
            'image_path'  => ['required', 'image'],
        ];
    }
}
