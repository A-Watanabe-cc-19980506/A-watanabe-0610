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
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルールの定義
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'last_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji' => ['required', 'string', 'max:30'],
            'first_name_kanji' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'between:7,50'],
        ];
    }

    /**
     * バリデーションエラーメッセージの定義
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            // セイ
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max'      => 'セイは:max文字以内で入力してください。',
            'last_name_kana.regex'    => '全角カタカナで入力してください。',

            // メイ
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max'      => 'メイは:max文字以内で入力してください。',
            'first_name_kana.regex'    => '全角カタカナで入力してください。',

            // 姓
            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max'      => '姓は:max文字以内で入力してください。',

            // 名
            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max'      => '名は:max文字以内で入力してください。',

            // メールアドレス
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email'    => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique'   => 'このメールアドレスはすでに使用されています。',

            // パスワード
            'password.required' => 'パスワードは必ず入力してください。',
            'password.between'  => 'パスワードは:min～:max文字で入力してください。',
        ];
    }
}
