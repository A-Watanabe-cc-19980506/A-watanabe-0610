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
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
            'text'       => 'required|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required'      => 'タイトルは必ず入力してください。',
            'title.max'           => 'タイトルは255文字以内で入力してください。',
            'start_at.required' => '開始日は必ず入力してください。',
            'start_at.date'     => '開始日は日付形式で入力してください。',
            'end_at.required'   => '終了日は必ず入力してください。',
            'end_at.date'       => '終了日は日付形式で入力してください。',
            'end_at.after_or_equal' => '終了日は開始日以降の日付を入力してください。',
            'text.required'       => '本文は必ず入力してください。',
            'text.max'            => '本文は255文字以内で入力してください。',
        ];
    }
}
