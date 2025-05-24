<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class ConfirmController extends Controller
{
    public function showConfirmForm(Request $request)
    {
        session([
            'user_data' => [
                'last_name_kana' => $request->input('last_name_kana'),
                'first_name_kana' => $request->input('first_name_kana'),
                'last_name_kanji' => $request->input('last_name_kanji'),
                'first_name_kanji' => $request->input('first_name_kanji'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]
        ]);
        // バリデーション（任意）
        $validator = Validator::make(
            $request->all(),
            [
                'last_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'first_name_kana' => ['required', 'string', 'max:30', 'regex:/^[ァ-ヶー　]+$/u'],
                'last_name_kanji' => ['required', 'string', 'max:30'],
                'first_name_kanji' => ['required', 'string', 'max:30'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'min:7', 'max:50'],
            ],
            [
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
                'password.max' => 'パスワードは7~50文字で入力してください。',
            ]
        );
        if ($validator->fails()) {
            return redirect('register') // ✅ 任意のリダイレクト先
                ->withErrors($validator)
                ->withInput();
        }
        // 確認画面を表示（POSTされた値を渡す）
        return view('confirm', ['input' => $validator->validated()]);
    }
    public function decision(Request $request)
    {
        $data = session('user_data');
        DB::table('users')->insert([
            'last_name_kana' => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 0,
        ]);
        return redirect()->route('complete');
    }
}