<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    /**
     * バリテーション
     */
    public function rules(): array
    {
        return[
            'email' => 'required|email',
            'password' => 'required|between:7,50',
        ];
    }
}