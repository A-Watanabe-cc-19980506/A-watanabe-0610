<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\User;


class StoreNotificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check() && auth()->user()->role == '1'; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'text' => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ];
    }
    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.string' => 'タイトルは文字列でなければなりません。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'text.required' => '内容はは必ず入力してください。',
            'text.string' => '内容は文字列でなければなりません。',
            'text.max' => '内容は255文字以内で入力してください。',
            'start_at.required' => '開始日は必ず入力してください。',
            'start_at.date' => '開始日は日付形式で入力してください。',
            'end_at.required' => '終了日は必ず入力してください。',
            'end_at.date' => '終了日は日付形式で入力してください。',
            'end_at.after_or_equal' => '終了日は開始日以降の日付を指定してください。',
        ];
    }
}
