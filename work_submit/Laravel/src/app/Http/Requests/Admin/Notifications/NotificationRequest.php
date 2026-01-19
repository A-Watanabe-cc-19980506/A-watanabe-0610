<?php

namespace App\Http\Requests\Admin\Notifications;

use Illuminate\Foundation\Http\FormRequest;

class NotificationRequest extends FormRequest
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
        return [
                 // お知らせ
            'title' => ['required', 'max:255'],
            'text' => ['required', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
        ];
    }

    public function messages()
    {
    
        return [
            // タイトル
            // タイトル

            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',

            // 内容
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.max' => 'お知らせ内容は255文字以内で入力してください。',

            // 開始日
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'start_at.date' => '日付形式で入力してください。',


            // 終了日
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.date' => '日付形式で入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',

        ];
    }
}
