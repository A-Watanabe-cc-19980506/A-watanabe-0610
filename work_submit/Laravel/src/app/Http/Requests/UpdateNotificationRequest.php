<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|max:255',
            'body' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'body.required' => 'お知らせ内容は必ず入力してください。',
            'body.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start_date.required' => 'お知らせ開始日は必ず入力してください。',
            'start_date.date' => 'お知らせ開始日は日付形式で入力してください。',
            'end_date.required' => 'お知らせ終了日は必ず入力してください。',
            'end_date.date' => 'お知らせ終了日は日付形式で入力してください。',
            'end_date.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ];
    }
}
