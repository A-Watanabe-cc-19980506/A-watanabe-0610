<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name'        => 'required|max:255',
            'price'       => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'image_path'  => 'nullable|image', 
        ];
    }
}