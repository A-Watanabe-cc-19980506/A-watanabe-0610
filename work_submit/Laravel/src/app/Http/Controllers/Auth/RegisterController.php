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
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * 入力確認画面
     */
    public function confirm(RegisterRequest $request)
    {
        $validatedData = $request->validated(); // FormRequest が自動でバリデーション
        // Session に保存
        $request->session()->put('register_data', $validatedData); 
        return view('auth.register_confirm',);
    }
    public function back(Request $request)
    {
        // パスワードだけ除外して入力内容を保持
        $data = $request->except('password');
        $request->flash(); // 入力値をセッションに保存

        return redirect()->route('register.form')->withInput($data);
    }
    /**
     * 登録完了処理
     */
    public function complete(Request $request)
    {
        // Session からデータを取り出す
        $data = session('register_data');

        // パスワードのハッシュ化
        $data['password'] = Hash::make($data['password']);

        $data['role'] =  User::ROLE_USER;

        // 保存
        User::create($data);

        // 完了画面を表示
        return view('auth.register_complete');
    }
}
