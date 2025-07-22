<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationRequest extends FormRequest
{
  public function authorize()
  {
  return true; // 認可チェックが不要な場合は true
  }
  public function rules()
  {
    return [
      'title' => 'required|max:255',
      'text' => 'required|max:255',
      'start_at' => 'required|date',
      'end_at' => 'required|date|after:start_date',
    ];
  }
  public function messages()
  {
    return [
      'title.required' => 'タイトルは必須です。',
      'title.max' => 'タイトルは２５５文字以内で入力してください。',

      'text.required' => 'お知らせ内容は必須です。',
      'text.max' => 'お知らせ内容は255文字以内で入力してください。',

      'start_at.required' => 'お知らせ開始日は必須です。',
      'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',

      'end_at.required' => 'お知らせ終了日は必須です。',
      'end_at.date' => 'お知らせ終了日は日付形式で入力してください。',
      'end_at.after' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    ];
  }
}
