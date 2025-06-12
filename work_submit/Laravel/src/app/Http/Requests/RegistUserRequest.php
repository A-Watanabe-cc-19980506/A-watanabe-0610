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
    public function attributes()
    {
        return [
            'last_name_kana' => 'セイ',
            'first_name_kana' => 'メイ',
            'last_name_kanji' => '姓',
            'first_name_kanji' => '名',
            'email' => 'メールアドレス',
            'password' => 'パスワード',
        ];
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
                'password' => ['required'],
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