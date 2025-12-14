<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'last_name_kana'   => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana'  => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji'  => ['required', 'string', 'max:30'],
            'first_name_kanji' => ['required', 'string', 'max:30'],
            'email'            => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:7', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください',
            'last_name_kana.regex'    => '全角カタカナで入力してください。',
            'last_name_kana.max'      => 'セイは30文字以内で入力してください',
        ];
    }
}
