<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoticeRequest extends FormRequest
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
            'title'     => 'required|max:255',
            'text'      => 'required|max:255',
            'start_at'  => 'required|date',
            'end_at'    => 'required|date|after_or_equal:start_at',
        ];
    }

    public function messages()
    {
        return [
            'title.required'        => 'タイトルは必ず入力してください。',
            'title.max'             => 'タイトルは255文字以内で入力してください。',

            'text.required'         => 'お知らせ内容は必ず入力してください。',
            'text.max'              => 'お知らせ内容は255文字以内で入力してください。',

            'start_at.required'     => '開始日は必ず入力してください。',
            'start_at.date'         => '開始日は日付形式で入力してください。',

            'end_at.required'       => '終了日は必ず入力してください。',
            'end_at.date'           => '終了日は日付形式で入力してください。',
            'end_at.after_or_equal' => '終了日は開始日以降の日付を指定してください。',
        ];
    }
}
