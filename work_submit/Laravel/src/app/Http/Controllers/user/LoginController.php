<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class LoginController extends Controller
{
    // ログイン画面遷移処理
    public function getLogin()
    {
        return view('user.login');
    }

    // ログイン認証
    public function postLogin(Request $request)
    {
        // バリデーションルール
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        // カスタムエラーメッセージ
        $messages = [
            'email.required' => 'メールアドレスは必須です。',
            'password.required' => 'パスワードは必須です。',
        ];

        // バリデーション
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 認証クレデンシャル
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            // 認証成功
            $user = Auth::user();
            if ($user->role == User::ROLE_ADMIN) {
                // 管理ユーザー
                return redirect()->route('admin.index');
            } else {
                // 一般ユーザー
                return redirect()->route('top');
            }
        } else {
            // 認証失敗
            return redirect()->back()->withErrors([
                'credentials' => '入力された情報に誤りがあります。',
            ])->withInput();
        }
    }

    // ログアウト処理
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('top');
    }
}
