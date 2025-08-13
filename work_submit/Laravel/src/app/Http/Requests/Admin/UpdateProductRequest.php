<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|min:1|max:999999999',
            'category_id' => 'sometimes|exists:categories,id',
            'image_path'  => 'sometimes|nullable|image|max:2048',
        ];
    }
    public function messages(): array {
        return (new StoreProductRequest)->messages();
    }
}
