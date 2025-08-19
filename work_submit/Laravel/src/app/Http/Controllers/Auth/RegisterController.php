<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    /**
     * 会員登録フォーム表示（入力保持対応）
     */
    public function showRegistrationForm(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->flash();
        }
        return view('auth.register');
    }

    /**
     * 入力確認画面
     */
    public function confirm(RegisterRequest $request)
    {
    $validatedData = $request->validated(); // FormRequest が自動でバリデーション
    return view('auth.register_confirm', ['data' => $validatedData]);
    }

    /**
     * 登録完了処理
     */
    public function complete(Request $request)
    {
        // --- （安全に）受け取る部分だけを抜き出す ---
        $data = $request->only([
            'last_name_kana',
            'first_name_kana',
            'last_name_kanji',
            'first_name_kanji',
            'email',
            'password',
        ]);

        // パスワードのハッシュ化
        $data['password'] = Hash::make($data['password']);

        $data['role'] = 0;

        // 保存
        User::create($data);

        // 完了画面を表示
        return view('auth.register_complete');
    }
}
