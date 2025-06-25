<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    public function register()
    {
       return view('register');
    }

    public function confirm(Request $request)
    {
     if ($request->isMethod('post')){
         $validated = $request->validate([
        // バリデーション内容
        'last_name_kana' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
        'first_name_kana' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
        'last_name_kanji' => 'required|max:30',
        'first_name_kanji' => 'required|max:30',
        'email' => 'required|unique:users,email|email',
        'password' => 'required|min:7|max:50',
    ],[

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
      //   パスワード
      'password.min' => 'パスワードは7~50文字で入力してください。',
    'password.max' => 'パスワードは7~50文字で入力してください。',
    'password.required' => 'パスワードは必須です。',
    ]);
         $request->session()->put('register_data', $validated);
       return view('confirm', ['data' => $validated]);
    }
  if (!$request->session()->has('register_data')) {
            return redirect()->route('register');
        }
        $data = $request->session()->get('register_data');
        return view('confirm', ['data' => $data]);
    }


    public function complete(Request $request)
    {
$data = $request->session()->get('register_data');
          if (!$data) {
            return redirect()->route('register');
        }


        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => 0, // 例: 一般ユーザー
        ]);
        $request->session()->forget('register_data');
       return view('complete');
    }
}

