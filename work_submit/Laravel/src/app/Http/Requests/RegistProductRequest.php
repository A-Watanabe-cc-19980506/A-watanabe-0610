<?php

namespace App\Http\Requests;

use App\Rules\CheckCategoryIdRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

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
        return [
            'first_name_kana' => 'required|string|max:30|regex:/^[ァ-ヶー]+$/u',
            'last_name_kana' => 'required|string|max:30|regex:/^[ァ-ヶー]+$/u',
            'first_name' => 'required|string|max:30',
            'last_name' => 'required|string|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:7|max:50',
        ];
    }

    public function messages()
    {
        return [
            'first_name_kana.required' => 'メイは必ず入力してください。',
            'first_name_kana.max' => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex' => '全角カタカナで入力してください。',
            'last_name_kana.required' => 'セイは必ず入力してください。',
            'last_name_kana.max' => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex' => '全角カタカナで入力してください。',
            'first_name.required' => '名は必ず入力してください。',
            'first_name.max' => '名は30文字以内で入力してください。',
            'last_name.required' => '姓は必ず入力してください。',
            'last_name.max' => '姓は30文字以内で入力してください。',
            'email.required' => 'メールアドレスは必ず入力してください。',
            'email.email' => 'ご入力いただいたメールアドレスは正しい形式ではありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
            'password.required' => 'パスワードは必ず入力してください。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ];
    }
}
