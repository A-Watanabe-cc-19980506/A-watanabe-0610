<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Route;
use function PHPUnit\Framework\returnArgument;

class RegistUserRequest extends FormRequest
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
        if ($this->routeIs('confirm')) {
            return [
                'last_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'first_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'last_name_kanji' => ['required', 'string', 'max:30'],
                'first_name_kanji' => ['required', 'string', 'max:30'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'min:7', 'max:50'],
            ];
        }
        if ($this->routeIs('login')) {
            return [
                'email' => ['required', 'email'],
                'password' => ['required']
            ];
        }
        return [];
    }
    public function messages()
    {
        if ($this->routeIs('confirm')) {
            return [
                'last_name_kana.max' => 'セイは30文字以内で入力してください。',
                'last_name_kana.required' => 'セイは必ず入力してください。',
                'last_name_kana.regex' => '全角カタカナで入力してください。',
                'first_name_kana.max' => 'メイは30文字以内で入力してください。',
                'first_name_kana.required' => 'メイは必ず入力してください。',
                'first_name_kana.regex' => '全角カタカナで入力してください。',
                'last_name_kanji.max' => '姓は30文字以内で入力してください。',
                'last_name_kanji.required' => '姓は必ず入力してください。',
                'first_name_kanji.max' => '名は30文字以内で入力してください。',
                'first_name_kanji.required' => '名は必ず入力してください。',
                'email.required' => 'メールアドレスは必ず入力してください。',
                'email.unique' => 'このメールアドレスはすでに使用されています。',
                'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
                'password.required' => 'パスワードは必ず入力してください。',
                'password.min' => 'パスワードは7~50文字で入力してください。',
                'password.max' => 'パスワードは7~50文字で入力してください。'
            ];
        }
        if ($this->routeIs('login')) {
            return [
                'email.required' => 'メールアドレスは必ず入力してください。',
                'password.required' => 'パスワードは必ず入力してください。'
            ];
        }
        return [];
    }
    protected function getRedirectUrl()
    {
        if ($this->routeIs('confirm')) {
            return URL('register');
        }
        if ($this->routeIs('login')) {
            return URL('login');
        }
    }
}