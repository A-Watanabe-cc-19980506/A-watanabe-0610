<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'      => 'required|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
            'body'       => 'required|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required'      => 'タイトルは必ず入力してください。',
            'title.max'           => 'タイトルは255文字以内で入力してください。',
            'start_date.required' => '開始日は必ず入力してください。',
            'start_date.date'     => '開始日は日付形式で入力してください。',
            'end_date.required'   => '終了日は必ず入力してください。',
            'end_date.date'       => '終了日は日付形式で入力してください。',
            'body.required'       => '本文は必ず入力してください。',
            'body.max'            => '本文は255文字以内で入力してください。',
        ];
    }
}
