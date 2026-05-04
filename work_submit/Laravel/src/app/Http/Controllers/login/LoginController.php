<?php
namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistUserRequest;
use App\Http\Requests\RegistLoginRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    public function loginShow () {
        return view('login.login');
    }

    public function login( RegistLoginRequest $request ) {
        $email = $request->email;
        $password = $request->password;

        // 登録済みユーザ判定
        if ( Auth::attempt ([
            'email' =>$email,
            'password' =>$password 
        ])) {
            $user = Auth::user();
            $role = $user->role;
            if ( $role == User::ADMIN ) {
                return redirect('/admin');
            } else {
                // 一般ユーザとしてログイン
                return redirect('/');
            }
        } else {
            $loginError = '入力された情報に誤りがあります。';
            return view('login.login',compact('loginError'));
        }
    }

    // 登録画面アクセス
    public function registration() {
        return view('login.registration');
    }


    // 確認画面アクセス
    public function confirm(RegistUserRequest $request) {
        if ( $request ) {
            $last_name_kana = $request->last_name_kana;
            $first_name_kana = $request->first_name_kana;
            $last_name_kanji = $request->last_name_kanji;
            $first_name_kanji = $request->first_name_kanji;
            $email = $request->email;
            $password = $request->password;
        
            $request->session()->put([
                'last_name_kana' => $last_name_kana,
                'first_name_kana' => $first_name_kana,
                'last_name_kanji' => $last_name_kanji,
                'first_name_kanji' => $first_name_kanji,
                'email' => $email,
                'password' => $password,
                'regist' => 'no',
            ]);
            // セッションに詰めて、確認画面へ
            return view('login.confirm');
        }
    }

    // 完了画面アクセス
    public function complete(Request $request){
        if( session('regist') == 'no' ) {
            // セッションの値を変数に詰める
            $last_name_kana= session('last_name_kana');
            $first_name_kana = session('first_name_kana');
            $last_name_kanji = session('last_name_kanji');
            $first_name_kanji = session('first_name_kanji');
            $email = session('email');
            $password = session('password');
            $password = Hash::make($password);
            
            // DBに挿入
            $create = new User;
            $create ->last_name_kana= $last_name_kana;
            $create ->first_name_kana = $first_name_kana;
            $create ->last_name_kanji = $last_name_kanji;
            $create ->first_name_kanji = $first_name_kanji;
            $create ->email = $email;
            $create ->password = $password;
            $create ->role = 0;

            // DBを保存し、セッションを削除する
            $create -> save();
            session()->flush();
            return view('login.complete');
        }else{
            // 登録済みの場合、ログイン画面に戻る
            return redirect('/login');
        }
    }
    
    // ログアウトし、セッションデータを削除
    public function logout() {
        Auth::logout();
        session()->invalidate();
        return redirect('/');
    }
}







