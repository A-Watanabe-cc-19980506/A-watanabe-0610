<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register()
    {
       return view('register');
    }
    public function confirm(Request $request)
    {
         $validated = $request->validate([
        // バリデーション内容
        'kana_lastname' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
        'kana_name' => 'required|max:30|regex:/^[ァ-ンヴー\s]+$/u',
        'lastname' => 'required|max:30',
        'name' => 'required|max:30',
        'register_email' => 'required|unique:table,column|email',
        'register_pas' => 'required|min:7|max:50',
    ],[

        // エラーメッセージ
        // セイ
        'kana_lastname.required' => '名前は必須です。',
        'kana_lastname.max' => '名前は30文字以内で入力してください。',
        'kana_lastname.regex' => '全角カタカナで入力してください',
        // メイ
        'kana_name.required' => '名前は必須です。',
        'kana_name.max' => '名前は30文字以内で入力してください。',
        'kana_name.regex' => '全角カタカナで入力してください',
        // 姓
        'lastname.required' => '名前は必須です。',
        'lastname.max' => '名前は30文字以内で入力してください。',
        // 名
        'name.required' => '名前は必須です。',
        'name.max' => '名前は30文字以内で入力してください。',
    ]);
       return view('confirm', ['data' => $validated]);
    }
    public function complete()
    {
       return view('complete');
    }
}

