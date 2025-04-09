<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistNoticeRequest extends FormRequest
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
            'title' => 'required|max:255',
            'content' => 'required|max:255',
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start_date',
        ];
    }
    public function messages(): array
    {
        return[
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'content.required' => 'お知らせ内容は必ず入力してください。',
            'content.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start.required' => 'お知らせ開始日は必ず入力してください。',
            'start.date' => 'お知らせ開始日は日付形式で入力してください。',
            'end.required' => 'お知らせ終了日は必ず入力してください。',
            'end.date' => 'お知らせ終了日は日付形式で入力してください。',
            'end.after' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',

        ];
    }
}
