<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationsRequest extends FormRequest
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
            'title' => ['required','max:255'],
            'text' => ['required','max:255'],
            'start_at' => ['required','date'],
            'end_at' => ['required','date','after_or_equal:start_at'],
        ];
    }

    public function messages()
    {
        return [
            // タイトル
            'title.required' => 'タイトルを入力してください。',
            'title.max'      => 'タイトルは255文字以内で入力してください。',

            // 内容
            'text.required' => 'お知らせ内容を入力してください。',
            'text.max'      => 'お知らせ内容は255文字以内で入力してください。',

            // 開始
            'start_at.required' => 'お知らせ開始日を入力してください。',
            'start_at.date'     => 'お知らせ開始日は日付形式で入力してください。',

            // 終了
            'end_at.required' => 'お知らせ終了日を入力してください。',
            'end_at.date'     => 'お知らせ終了日は日付形式で入力してください。',
            'end_at.after_or_equal:start_at' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。'
        ];
    }

}
