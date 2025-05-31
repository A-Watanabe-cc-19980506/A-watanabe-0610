<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Route;
use function PHPUnit\Framework\returnArgument;

class RegistProductRequest extends FormRequest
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
        if ($this->routeIs('confirm')) {
            return [
                'last_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'first_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'last_name_kanji' => ['required', 'string', 'max:30'],
                'first_name_kanji' => ['required', 'string', 'max:30'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'min:7', 'max:50'],
            ];
        }
        if ($this->routeIs('login')) {
            return [
                'email' => ['required', 'email'],
                'password' => ['required']
            ];
        }
        if ($this->routeIs('admin.product.add_table')||$this->routeIs('admin.product.update')) {
            return [
                'category_id' => ['required', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'price' => ['required', 'min:0', 'max:999999999'],
                'image_path' => ['required'],
            ];
        }
        if ($this->routeIs('admin.notice_add_table') || $this->routeIs('admin.notice_update')) {
            return [
                'title' => ['required', 'max:255'],
                'text' => ['required', 'string', 'max:255'],
                'start_at' => ['required', 'date'],
                'end_at' => ['required', 'date', 'after:start_at'],
            ];
        }
        return [];

    }
    public function messages()
    {
        if ($this->routeIs('confirm')) {
            return [
                'last_name_kana.max' => 'セイは30文字以内で入力してください。',
                'last_name_kana.required' => 'セイは必ず入力してください。',
                'last_name_kana.regex' => '全角カタカナで入力してください。',
                'first_name_kana.max' => 'メイは30文字以内で入力してください。',
                'first_name_kana.required' => 'メイは必ず入力してください。',
                'first_name_kana.regex' => '全角カタカナで入力してください。',
                'last_name_kanji.max' => '姓は30文字以内で入力してください。',
                'last_name_kanji.required' => '姓は必ず入力してください。',
                'first_name_kanji.max' => '名は30文字以内で入力してください。',
                'first_name_kanji.required' => '名は必ず入力してください。',
                'email.required' => 'メールアドレスは必ず入力してください。',
                'email.unique' => 'このメールアドレスはすでに使用されています。',
                'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
                'password.required' => 'パスワードは必ず入力してください。',
                'password.min' => 'パスワードは7~50文字で入力してください。',
                'password.max' => 'パスワードは7~50文字で入力してください。'
            ];
        }
        if ($this->routeIs('login')) {
            return [
                'email.required' => 'メールアドレスは必ず入力してください。',
                'password.required' => 'パスワードは必ず入力してください。'
            ];
        }
        if ($this->routeIs('admin.product.add_table') || $this->routeIs('admin.product.update')) {
            return [
                'category_id.required' => 'カテゴリIDは必ず入力してください。',
                'category_id.exists' => '存在しないカテゴリです。',
                'name.required' => '商品名は必ず入力してください。',
                'name.max' => '商品名は255文字以内で入力してください。',
                'price.required' => '価格は必ず入力してください。',
                'price.max' => '価格は1桁から9桁の間で指定してください。',
                'price.min' => '価格は1桁から9桁の間で指定してください。',
                'image_path.required' => '商品画像は必ず入力してください。'
            ];
        }
        if ($this->routeIs('admin.notice_add_table') || $this->routeIs('admin.notice_update')) {
            return [
                'title.required' => 'タイトルは必ず入力してください。',
                'title.max' => 'タイトルは255文字以内で入力してください。',
                'text.required' => 'お知らせ内容は必ず入力してください。',
                'text.max' => 'お知らせ内容は255文字以内で入力してください。',
                'start_at.required' => 'お知らせ開始日は必ず入力してください。',
                'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
                'end_at.required' => 'お知らせ終了日は必ず入力してください。',
                'end_at.after' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
                'end_at.date' => 'お知らせ終了日は日付形式で入力してください。'
            ];
        }
        return [];
    }
    protected function getRedirectUrl()
    {
        if ($this->routeIs('confirm')) {
            return URL('register');
        }
        if ($this->routeIs('login')) {
            return URL('login');
        }
        if ($this->routeIs('admin.product.add_table')) {
            return Route('admin.product.add');
        }
        if ($this->routeIs('admin.notice_add_table')) {
            return Route('admin.notice_add');
        }
        if($this->routeIs('admin.product.update')){
            return URL(url()->previous());
        }
        if ($this->routeIs('admin.notice_update')) {
            return URL(url()->previous());
        }
    }
}