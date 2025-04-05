<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginUserRequest;

use Illuminate\Routing\Controller as BaseController;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class AuthController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    //会員登録
    public function confirm(RegistUserRequest $request)
    {
        return view('auth.confirm');
    }

    //会員情報をテーブルに登録
    public function complete(Request $request)
    {
        $user = new User;
        $user->last_name_kana = $request->last_name_kana;
        $user->first_name_kana = $request->first_name_kana;
        $user->last_name_kanji = $request->last_name_kanji;
        $user->first_name_kanji = $request->first_name_kanji;
        $user->email = $request->email;
        $user->password = Hash::make(session('password'));
        $user->role = 0; //一般ユーザー
        $user->save();
        return view('auth.complete');
    }

    //ログイン認証
    public function authLogin(LoginUserRequest $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate(); //セッションの再生成

            $user = Auth::user();

            if($user['role'] == 0){
                //一般ユーザー
                return redirect()->intended('/top');
            } else {
                //管理ユーザー
                return redirect()->intended('/admin');
            }

        } else {
            return back()
                ->withErrors([ //エラー内容記載
                    'auth_error' => '入力された情報に誤りがあります。',
                ])->withInput([ //入力データの付加※バリデーションエラーではないので、ログイン画面にてoldセッションから取得するのではなくここからpost値をoldインプットとして返す
                    'email' => $request->email,
                ]);
        }
    }

    //ログアウト
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->intended('/top');
    }

    //ログイン画面
    public function login(){

        $user = Auth::user(); //認証ユーザー情報

        if($user){ //既にログインしている場合はログアウト画面へ遷移
            return view('auth.logout');
        }
        
        return view('auth.login');
    }
}
