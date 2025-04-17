<?php

namespace App\Http\Requests;

use App\Rules\DupEmailRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Unique;

class RegistrationRequest extends FormRequest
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
        return [
            //
                'last_name_kana' =>['required','string','max:30','regex:/^[ァ-ヶー]+$/u'],
                'first_name_kana' =>['required','string','max:30','regex:/^[ァ-ヶー]+$/u'],
                'last_name_kanji' =>['required','string','max:30'],
                'first_name_kanji'=> ['required','string','max:30'],
                'email' => ['required','email','unique:users','string'],
                'password'=>['required','between:7,50','string']
        ];
    }
    public function messages():array{
        return[
            'last_name_kana.required'=>'セイは必ず入力してください。',
            'last_name_kana.string' => '文字列で入力してください。',
            'last_name_kana.max'=>'セイは30文字以内で入力してください。',
            'last_name_kana.regex'=>'全角カタカナで入力してください。',

            'first_name_kana.required'=>'メイは必ず入力してください。',
            'first_name_kana.string' => '文字列で入力してください。',
            'first_name_kana.max'=>'メイは30文字以内で入力してください。',
            'first_name_kana.regex'=>'全角カタカナで入力してください。',

            'last_name_kanji.required'=>'姓は必ず入力してください。',
            'last_name_kanji.string' => '文字列で入力してください。',
            'last_name_kanji.max'=>'姓は30文字以内で入力してください。',

            'first_name_kanji.required'=>'名は必ず入力してください。',
            'first_name_kanji.string' => '文字列で入力してください。',
            'first_name_kanji.max'=>'名は30文字以内で入力してください。',
            
            'email.required'=>'メールアドレスは必ず入力してください。',
            'email.string' => '文字列で入力してください。',
            'email.email'=>'ご入力いただいたメールアドレスは正しいメールアドレスの形式ではありません。',
            'email.unique'=>'このメールアドレスはすでに使用されています。',
            
            'password.required'=>'パスワードは必ず入力してください。',
            'password.string' => '文字列で入力してください。',
            'password.between'=>'パスワードは7～50文字で入力してください。',
        ]; 
    }
}    
