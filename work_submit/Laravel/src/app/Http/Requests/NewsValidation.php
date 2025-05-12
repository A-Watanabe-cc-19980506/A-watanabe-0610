<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsValidation extends FormRequest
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
            "title" => ["required", "max:255"],
            "text" => ["required", "max:255"],
            "start" => ["required", "date", "after:yesterday"],
            "end" => ["required", "date", "after_or_equal:start"],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは:max文字以内で入力してください。',
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.max' => 'お知らせ内容は:max文字以内で入力してください。',
            'start.required' => 'お知らせ開始日は必ず入力してください。',
            'start.date' => 'お知らせ開始日は日付形式で入力してください。',
            'start.after' => 'お知らせ開始日は今日以降の日付を指定してください。',
            'end.required' => 'お知らせ終了日は必ず入力してください。',
            'end.date' => 'お知らせ終了日は日付形式で入力してください。',
            'end.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ];
    }
}