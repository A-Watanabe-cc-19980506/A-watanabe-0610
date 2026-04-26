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
            'title' => 'required|max:255',
            'content' => 'required|max:255',
            'start_day' => 'required|date',
            'end_day' => 'required|date|after_or_equal:start_day',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',

            'content.required' => 'お知らせ内容は必ず入力してください。',
            'content.max' => 'お知らせ内容は255文字以内で入力してください。',

            'start_day.required' => 'お知らせ開始日は必ず入力してください。',
            'start_day.date' => 'お知らせ開始日は日付形式で入力してください。',

            'end_day.required' => 'お知らせ終了日は必ず入力してください。',
            'end_day.date' => 'お知らせ終了日は日付形式で入力してください。',
            'end_day.after_or_equal' => 'お知らせ終了日は開始日以降の日付を指定してください。',
        ];
    }
}