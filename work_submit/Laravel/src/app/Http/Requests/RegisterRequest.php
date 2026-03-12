<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        return [
            'last_name_kana' => ['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required','max:30'],
            'first_name_kanji' => ['required','max:30'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','min:7','max:50']
        ];
    }
}
