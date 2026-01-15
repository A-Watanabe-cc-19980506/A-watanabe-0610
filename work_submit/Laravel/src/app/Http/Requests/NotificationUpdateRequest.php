<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.string'   => 'タイトルは文字列で入力してください。',
            'title.max'      => 'タイトルは255文字以内で入力してください。',

            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.string'   => 'お知らせ内容は文字列で入力してください。',
            'text.max'      => 'お知らせ内容は255文字以内で入力してください。',

            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'start_at.date'     => 'お知らせ開始日は日付形式で入力してください。',

            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.date'     => 'お知らせ終了日は日付形式で入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日は開始日以降の日付を入力してください。',
        ];
    }

    public function attributes()
    {
        return [
            'title'    => 'タイトル',
            'text'     => 'お知らせ内容',
            'start_at' => 'お知らせ開始日',
            'end_at'   => 'お知らせ終了日',
        ];
    }
}


