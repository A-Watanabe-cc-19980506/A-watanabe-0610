<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Userモデル(userテーブルを操作する窓口)  を使いますって宣言
use App\Models\User;
// Hashという便利クラスを使いますって宣言
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller


{
    // 登録画面を表示
    // この処理の名前がshowRegistrationForm
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // 登録処理
    // 「フォームで送られてきたデータを$request って名前で受け取る
    // この形で覚えちゃっていい
    public function register(RegisterRequest $request)
    {
        // Userモデルにお願い、「新しいユーザー1件作って」
        User::create([
            'first_name_kana' => $request->first_name_kana,
            'last_name_kana' => $request->last_name_kana,
            'first_name_kanji' => $request->first_name_kanji,
            'last_name_kanji' => $request->last_name_kanji,
            'email' => $request->email,
            // Hash::make()  暗号化して保存
            'password' => Hash::make($request->password),
            'role' => 0,

        ]);
        // 完了終わったらログイン画面に移動
        // 完了画面を表示
        return redirect()->route('register.complete');

    }


    // ログアウト
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }


    // エラーメッセージ出すやつ
    public function confirm(RegisterRequest $request)
    {
        return view('auth.confirm', [
            // フォームで送られてきた値をそのまま書いてる
            'input' => $request->all(),
        ]);
    }

    // 戻るボタン押したときに保存される処理
public function back(Request $request)
{
    return redirect()
        ->route('register.form')
        ->withInput();
}

}
