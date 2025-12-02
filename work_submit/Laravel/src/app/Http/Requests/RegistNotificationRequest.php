<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistNotificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'text'  => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max'      => 'タイトルは255文字以内で入力してください。', 
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.max'      => 'お知らせ内容は255文字以内で入力してください。',
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.after_or_equal' => '・　お知らせ終了日はお知らせ開始日以降の日付を指定してください。', 
        ];
    }
}