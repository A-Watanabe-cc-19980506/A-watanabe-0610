<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {   
        if ($this->path() == 'registration/comfirm')
        {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'last_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'first_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email' => 'required|email|unique:users',
            'password' => 'required|between:7,50',
        ];
    }

    public function attributes()
    {
        return [
            'last_name_kana' => 'セイ',
            'first_name_kana' => 'メイ',
            'last_name_kanji' => '姓',
            'first_name_kanji' => '名',
            'email'           => 'メールアドレス',
            'password'        => 'パスワード',
        ];
    }
}
