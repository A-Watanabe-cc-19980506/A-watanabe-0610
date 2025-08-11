<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

// ユーザー登録用のFormRequestをインポート
use App\Http\Requests\UserStoreRequest;

class RegisterController extends Controller
{
    // 登録フォームを表示
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * 入力内容の確認画面を表示
     *
     * @param UserStoreRequest $request バリデーション済みのリクエスト
     */
    public function confirm(UserStoreRequest $request)
    {
        // FormRequestが自動的にバリデーションを実行し、成功した場合のみこのメソッドが呼ばれる
        // $request->validated() で、バリデーション済みのデータのみを取得
        Session::put('register_data', $request->validated());

        return view('auth.confirm', [
            'data' => Session::get('register_data')
        ]);
    }

    /**
     * 登録を完了し、データベースに保存
     *
     * @param UserStoreRequest $request バリデーション済みのリクエスト
     */
    public function complete(UserStoreRequest $request)
    {
        // セッションからデータが取得できない場合は、登録フォームに戻す
        $data = Session::get('register_data');
        if (!$data) {
            return redirect()->route('register');
        }

        // セッションのデータと現在のリクエストデータをマージして最終データを生成
        $userData = array_merge($data, $request->validated());

        // データベースにユーザー情報を保存
        User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            // パスワードは必ずハッシュ化して保存する
            'password' => Hash::make($userData['password']),
        ]);

        // セッションから登録データを削除
        Session::forget('register_data');

        return redirect()->route('register.completeSuccess')->with('success', '登録が完了しました！');
    }

    // 登録完了後のサンクスページ
    public function completeSuccess()
    {
        return view('auth.complete');
    }
}
