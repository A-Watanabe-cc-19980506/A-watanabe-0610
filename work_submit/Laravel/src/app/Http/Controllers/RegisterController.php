<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function show()
    {
        return view('user.register'); 
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana'   => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'first_name_kana'  => ['required', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
            'last_name_kanji'  => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'min:7', 'max:50'],
        ],[
            'last_name_kana.required'   => 'セイは必ず入力してください。',
            'last_name_kana.max'        => 'セイは30文字以内で入力してください。',
            'last_name_kana.regex'      => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required'  => 'メイは必ず入力してください。',
            'first_name_kana.max'       => 'メイは30文字以内で入力してください。',
            'first_name_kana.regex'     => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required'  => '姓は必ず入力してください。',
            'last_name_kanji.max'       => '姓は30文字以内で入力してください。',

            'first_name_kanji.required' => '名は必ず入力してください。',
            'first_name_kanji.max'      => '名は30文字以内で入力してください。',

            'email.required'            => 'メールアドレスは必ず入力してください。',
            'email.email'               => 'ご入力いただいたメールアドレスは正しいメールアドレス形式ではありません。',
            'email.unique'              => 'このメールアドレスはすでに使用されています。',

            'password.required'         => 'パスワードは必ず入力してください。',
            'password.min'              => 'パスワードは7~50文字で入力してください。',
            'password.max'              => 'パスワードは7~50文字で入力してください。',
        ]);
        $request->session()->put('register_data', $validated);
        return view('user.confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = $request->session()->get('register_data');
        if (!$data) {
            return redirect()->route('register.show');
        }

        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => User::ROLE_USER,
        ]);

        $request->session()->forget('register_data');
        return view('user.complete');
    }

    public function back(Request $request)
    {
        $data = $request->session()->get('register_data');
        if ($data) {
            unset($data['password']);

            return redirect()
                ->route('register.show')
                ->withInput($data);
        }
        return redirect()->route('register.show');
    }
}
