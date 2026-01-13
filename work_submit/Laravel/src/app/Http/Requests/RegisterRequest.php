<?php



namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            // セイ（全角カタカナ）
            // フォームの「セイ」をチェックします
            'last_name_kana' => [
                'required',
                'max:30',
                // 全角カタカナだけ許可
                'regex:/^[ァ-ヶー]+$/u',
            ],

            // メイ（全角カタカナ）
            'first_name_kana' => [
                'required',
                'max:30',
                'regex:/^[ァ-ヶー]+$/u',
            ],

            // 姓
            'last_name_kanji' => [
                'required',
                'max:30',
            ],

            // 名
            'first_name_kanji' => [
                'required',
                'max:30',
            ],

            // メール
            'email' => [
                'required',
                'email',
                // usersテーブルのemail列で、被ってたらダメ
                'unique:users,email',
            ],

            // パスワード
            'password' => [
                'required',
                'string',
                'min:7',
                'max:50',
            ],
        ];
    }

    // $messageで表示されるエラーメッセージ
    public function messages()
    {
        return [
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required' => '姓は必ず入力してください。',
            'last_name_kanji.max' => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max' => '名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => '正しいメール形式で入力してください。',
            'email.unique' => 'このメールアドレスは既に使われています。',

            'password.required' => 'パスワードは必ず入力してください。',
            'password.min' => 'パスワードは7文字以上です。',
            'password.max' => 'パスワードは50文字以内です。',
        ];
    }
}
