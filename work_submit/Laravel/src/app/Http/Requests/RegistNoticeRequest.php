<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Route;
use function PHPUnit\Framework\returnArgument;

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

        if ($this->routeIs('admin.notices.store') || $this->routeIs('admin.notices.update')) {
            return [
                'title' => ['required', 'max:255'],
                'text' => ['required', 'string', 'max:255'],
                'start_at' => ['required', 'date'],
                'end_at' => ['required', 'date', 'after_or_equal:start_at'],
            ];
        }
        return [];

    }
    public function messages()
    {

        if ($this->routeIs('admin.notices.store') || $this->routeIs('admin.notices.update')) {
            return [
                'title.required' => 'タイトルは必ず入力してください。',
                'title.max' => 'タイトルは255文字以内で入力してください。',
                'text.required' => 'お知らせ内容は必ず入力してください。',
                'text.max' => 'お知らせ内容は255文字以内で入力してください。',
                'start_at.required' => 'お知らせ開始日は必ず入力してください。',
                'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
                'end_at.required' => 'お知らせ終了日は必ず入力してください。',
                'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
                'end_at.date' => 'お知らせ終了日は日付形式で入力してください。'
            ];
        }
        return [];
    }
    protected function getRedirectUrl()
    {
        if ($this->routeIs('admin.notices.store')) {
            return Route('admin.notices.create');
        }
        if ($this->routeIs('admin.notices.update')) {
            return URL(url()->previous());
        }
    }
}