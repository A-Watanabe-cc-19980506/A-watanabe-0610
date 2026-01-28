<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    // ログイン画面表示
    public function showLogin(){
        // if (Auth::check()){
        //     return view('auth.logout');
        // }
        
        // 未ログイン
        return view('auth.login');
    }

    public function login(LoginRequest $request){

        // バリテーション済のデータを取得
        $credentials = $request->validated();

        // 認証
        if (Auth::attempt($credentials)){
            $request -> session() -> regenerate();
            // ユーザーは認証のみ
            $user = Auth::user(); // 現在のユーザー情報を取得

            // 管理者だったら
            if ($user->role === 1){
                return redirect() -> route('admin.index');
            }
            // 一般ユーザー
            return redirect() -> route('user');
        }

        // エラー
        return back()->withErrors([
            'password' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    // ログアウト
    public function logout(Request $request){

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect () -> route('user');
    }
}
