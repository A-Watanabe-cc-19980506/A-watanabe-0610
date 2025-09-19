<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class NoticeRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }
  public function rules(): array
  {
    return [
      'title' => ['required','string','max:255'],
      'body' => ['required','string','max:255'],
      'start_at' => ['required','date'],
      'end_at' => ['required','date','after_or_equal:start_at'],
    ];
  }
  public function attributes(): array
  {
    return [
      'title' => 'タイトル',
      'body' => 'お知らせ内容',
      'start_at' => 'お知らせ開始日',
      'end_at' => 'お知らせ終了日',
    ];
  }
  public function messages(): array
  {
    return [
      'title.required' => 'タイトルは必ず入力してください。',
      'title.max' => 'タイトルは255文字以内で入力してください。',
      'body.required' => 'お知らせ内容は必ず入力してください。',
      'body.max' => 'お知らせ内容は255文字以内で入力してください。',
      'start_at.required' => 'お知らせ開始日は必ず入力してください。',
      'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
      'end_at.required' => 'お知らせ終了日は必ず入力してください。',
      'end_at.date' => 'お知らせ終了日は日付形式で入力してください。',
      'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    ];
  }
  protected function prepareForValidation(): void
  {
    if (!$this->filled('body') && $this->filled('text')) {
      $this->merge(['body' => $this->input('text')]);
    }
  }
}
