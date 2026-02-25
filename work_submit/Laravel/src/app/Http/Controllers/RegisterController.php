<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; 

class RegisterController extends Controller
{
    public function showRegister()
    {
        $data = session('form');

        return view('register.register', [
            'data' => $data
        ]);
    }
    public function confirm(Request $request)
    {
        $request->validate([
            'kana_surname'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'kana_name'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'surname'=>['required','max:30'],
            'name'=>['required','max:30'],
            'email'=>['required','email','unique:users,email'],
            'password'=>['required','min:7','max:50'],
        ],
        [
            'kana_surname.required' => 'カナ姓は必須です。',
            'kana_surname.max'      => 'カナ姓は30文字以内で入力してください。',
            'kana_surname.regex'    => 'カナ姓は全角カタカナで入力してください。',

            'kana_name.required'=>'カナ名は必須です。',
            'kana_name.max'=>'カナ名は30文字以内で入力してください。',
            'kana_name.regex'=>'カナ名は全角カタカナで入力してください。',

            'surname.required'=>'姓は必須です。',
            'surname.max'=>'姓は30文字以内で入力してください。',

            'name.required'=>'名は必須です。',
            'name.max'=>'名は30文字以内で入力してください。',

            'email.required' => 'メールアドレスは必須です。',
            'email.email'    => '正しいメール形式で入力してください。',
            'email.unique'   => 'このメールアドレスは既に登録されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min'      => 'パスワードは7文字以上で入力してください。',
            'password.max'      => 'パスワードは50文字以内で入力してください。',
        ]);

        $data = $request->only([
            'kana_surname','kana_name','surname','name','email'
        ]);
        $password=$request->input('password');

        session(['form'=>$data]);

        return view('register.confirm',[
            'data'=>$data,
            'password'=>$password,
        ]);
    }
    public function store(Request $request)
    {
        $validated=$request->validate([
            'kana_surname'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'kana_name'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'surname'=>['required','max:30'],
            'name'=>['required','max:30'],
            'email'=>['required','email','unique:users,email'],
            'password'=>['required','min:7','max:50'],
        ]);

        User::create([
            'last_name_kana'   => $validated['kana_surname'],
            'first_name_kana'  => $validated['kana_name'],
            'last_name_kanji'  => $validated['surname'],
            'first_name_kanji' => $validated['name'],
            'email'            => $validated['email'],
            'password'         => Hash::make($validated['password']),
            'role'             => 0,
        ]);
        return redirect()->route('completed');
    }

    public function complete()
    {
        return view('register.completed');
    }
}
