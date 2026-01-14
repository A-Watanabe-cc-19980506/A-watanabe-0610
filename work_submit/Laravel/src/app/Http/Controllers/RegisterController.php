<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    // 会員登録画面
    public function index(Request $request)
    {
        // sessionに保存されている入力値を取得
        $data = $request->session()->get('register_input', []);
        return view('register.index', compact('data'));
    }

    // 確認画面
    public function showConfirm(RegisterRequest $request)
    {
        // 入力値の取得
        $data = $request->all();
        // 入力値をセッションに保存
        $request->session()->put('register_input', $data);
        // 確認画面に表示
        return view('register.confirm', compact('data'));
    }

    // 完了画面
    public function showComplete(Request $request)
    {
        $data = $request->session()->get('register_input');

        // ユーザー登録
        User::create([
            'last_name_kana'   => $data['last_name_kana'],
            'first_name_kana'  => $data['first_name_kana'],
            'last_name_kanji'  => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => 0,
        ]);

        // セッション削除
        $request->session()->forget('register_input');
        return view('register.complete');
    }
}
