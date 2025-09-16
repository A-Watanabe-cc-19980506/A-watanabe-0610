<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRegisterRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'title'      => 'required|string|max:255',
            'body'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'body.required'  => '本文は必須です。',
            'start_date.required' => 'お知らせ開始日は必須です。',
            'start_date.date'     => '開始日は日付形式で入力してください。',
            'end_date.required'   => 'お知らせ終了日は必須です。',
            'end_date.date'       => '終了日は日付形式で入力してください。',
            'end_date.after_or_equal' => '終了日は開始日以降で入力してください。',
        ];
    }
}