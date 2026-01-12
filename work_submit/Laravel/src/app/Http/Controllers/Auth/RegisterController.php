<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller


{
    // 登録画面を表示
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // 登録処理
    public function register(RegisterRequest $request)
    {
        User::create([
            'first_name_kana' => $request->first_name_kana,
            'last_name_kana' => $request->last_name_kana,
            'first_name_kanji' => $request->first_name_kanji,
            'last_name_kanji' => $request->last_name_kanji,
            'email' => $request->email,
            // 暗号化して保存
            'password' => Hash::make($request->password),
            'role' => 0,

        ]);
        // 完了終わったらログイン画面に移動
        return redirect()->route('register.complete');

    }


    // ログアウト
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }


    // エラーメッセージ出す
    public function confirm(RegisterRequest $request)
    {
        return view('auth.confirm', [
            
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
