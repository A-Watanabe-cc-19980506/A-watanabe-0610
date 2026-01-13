<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ];
    }
}

