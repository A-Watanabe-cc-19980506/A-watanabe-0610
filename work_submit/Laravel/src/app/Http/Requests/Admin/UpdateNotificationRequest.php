<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ];
    }
    public function messages(): array {
        return (new StoreNotificationRequest)->messages();
    }
}
