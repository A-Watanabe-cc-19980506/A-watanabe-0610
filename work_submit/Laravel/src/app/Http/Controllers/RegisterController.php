<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    // 入力画面（GET）
    public function index()
    {
        return view('user.register');
    }

    // 確認画面
    public function confirm(Request $request)
    {
        $validated = $request->validate($this->rules());
        session(['register_data' => $validated]);
        return view('user.register_confirm', ['inputs' => $validated]);
    }

    // 戻る処理
    public function back(Request $request)
    {
         $data = session('register_data');

        // SESSIONがなければ入力画面へ
        if (!$data) {
            return redirect()->route('register.index');
        }

    // パスワードは保持しない
    unset($data['password']);
        return redirect()->route('register.index')
            ->withInput($data);
    }

    // 完了処理
    public function complete()
    {
        $data = session('register_data');

        // SESSIONがなければ不正遷移
        if (!$data) {
            return redirect()->route('register.index');
        }

        // データ登録
        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => bcrypt($data['password']),
            'role'             => User::ROLE_USER, // 一般ユーザー
        ]);

        // 登録後はSESSION削除
        session()->forget('register_data');

        return view('user.register_complete');
    }

    // バリデーションルールをまとめる
    private function rules()
    {
        return [
            'last_name_kana'   => ['required', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],
            'first_name_kana'  => ['required', 'max:30', 'regex:/\A[ァ-ヶー]+\z/u'],
            'last_name_kanji'  => ['required', 'max:30'],
            'first_name_kanji' => ['required', 'max:30'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'min:7', 'max:50'],
        ];
    }
}
