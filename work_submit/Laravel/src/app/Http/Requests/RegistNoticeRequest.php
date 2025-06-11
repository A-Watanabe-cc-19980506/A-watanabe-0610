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
    public function attributes()
    {
        return [
            'title' => 'タイトル',
            'text' => 'お知らせ',
            'start_at' => 'お知らせ開始日',
            'end_at' => 'お知らせ終了日',
        ];
    }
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