<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'last_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ヴー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヴー]+$/u'],
            'last_name_kanji' => ['required', 'max:30'],
            'first_name_kanji'=> ['required', 'max:30'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'string', 'min:7', 'max:50'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'last_name_kana.regex'   => 'セイは全角カタカナで入力してください。',
            'first_name_kana.regex'  => 'メイは全角カタカナで入力してください。',
            'first_name_kanji.max'   => '名（漢字）は30文字以内で入力してください。',
            'last_name_kanji.max'    => '姓（漢字）は30文字以内で入力してください。',
            'email.unique'           => 'このメールアドレスは既に登録されています。',
            'password.min'           => 'パスワードは7文字以上で入力してください。',
            'password.max'           => 'パスワードは50文字以内で入力してください。',
        ];
    }

}
