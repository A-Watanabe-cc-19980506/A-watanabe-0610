<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
  public function authorize()
  {
    return true; // 認可チェックが不要なら true のままでOK
  }

  public function rules()
  {
    return [
      // バリデーション内容
      'last_name_kana' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
      'first_name_kana' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
      'last_name_kanji' => 'required|max:30',
      'first_name_kanji' => 'required|max:30',
      'email' => 'required|unique:users,email|email',
      'password' => 'required|min:7|max:50',
    ];
  }
  public function messages()
  {
    return [
      // エラーメッセージ
      // セイ
      'last_name_kana.required' => '名前は必須です。',
      'last_name_kana.max' => '名前は30文字以内で入力してください。',
      'last_name_kana.regex' => '全角カタカナで入力してください',
      // メイ
      'first_name_kana.required' => '名前は必須です。',
      'first_name_kana.max' => '名前は30文字以内で入力してください。',
      'first_name_kana.regex' => '全角カタカナで入力してください',
      // 姓
      'last_name_kanji.required' => '名前は必須です。',
      'last_name_kanji.max' => '名前は30文字以内で入力してください。',
      // 名
      'first_name_kanji.required' => '名前は必須です。',
      'first_name_kanji.max' => '名前は30文字以内で入力してください。',
      //メール
      'email.required' => 'メールアドレスは必須です。',
      'email.unique' => 'このメールアドレスはすでに使用されています。',
      'email.email' => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
      //   パスワード
      'password.min' => 'パスワードは7~50文字で入力してください。',
      'password.max' => 'パスワードは7~50文字で入力してください。',
      'password.required' => 'パスワードは必須です。',
    ];
  }
}