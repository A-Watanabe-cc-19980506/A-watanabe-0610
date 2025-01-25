<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistNotificationRequest extends FormRequest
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
     *バリデーションルール
     * @return array
     */
    public function rules()
    {
        return[
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ];
    }

    /**
     *項目名

     * @return array
     */
    public function attributes()
    {
        return[
            'title' => 'タイトル',
            'text' => 'お知らせ内容',
            'start_at' => 'お知らせ開始日',
            'end_at' => 'お知らせ終了日',
        ];
    }

    /**
     *バリデーションメッセージ
     
     * @return array
     */
    public function messages()
    {
        return[
            'title.required' => ':attributeは必ず入力してください。',
            'text.required' => ':attributeは必ず入力してください。',
            'start_at.required' => ':attributeは必ず入力してください。',
            'end_at.required' => ':attributeは必ず入力してください。',
            'title.max' => ':attributeは255文字以内で入力してください。',
            'text.max' => ':attributeは255文字以内で入力してください。',
            'start_at.date' => ':attributeは日付形式で入力してください。',
            'end_at.date' => ':attributeは日付形式で入力してください。',
            'end_at.after' => ':attributeはお知らせ開始日以降の日付を指定してください。',
      ];
    }
}
