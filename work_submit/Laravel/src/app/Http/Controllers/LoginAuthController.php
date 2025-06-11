<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginAuthController extends Controller
{
    //ログイン
    public function login(Request $request)
    {
        //ロール判定
        $user = User::where('email', '=', $request['email'])->get();
        $json = json_decode($user, true);
        $role = $json[0]['role'];
        
        //ログイン処理
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials) && $role == 0) {
            $request->session()->regenerate();
            return redirect()->route('user.loginTop');
        }elseif(Auth::attempt($credentials) && $role == 1){
            $request->session()->regenerate();
            return redirect()->route('admin.index');
        }else{
            return redirect()->route('login')->with('message','入力された情報に誤りがあります。')->withInput();
        }
    }

    // ログアウト
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.top');
    }
}
