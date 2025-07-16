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
      'password' => 'required',
      'password' => 'required',
      'password' => 'required',
    ];
  }
  public function messages()
  {
    return [
      'email.required' => 'メールアドレスは必須です。',
      'email.email' => '入力された情報に誤りがあります。',
      'password.required' => 'パスワードは必須です。',
    ];
  }
}
