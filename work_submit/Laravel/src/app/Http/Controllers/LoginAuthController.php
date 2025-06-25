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
        //ログイン処理
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = User::where('email', '=', $request['email'])->get();
            $data = json_decode($user, true);
            $role = $data[0]['role'];

            if ($role == 0) {
                $request->session()->regenerate();
                return redirect()->route('user.top');

            } elseif ($role == 1) {
                $request->session()->regenerate();
                return redirect()->route('admin.index');
            }
        } else {
            return redirect()->route('login')->with('message', '入力された情報に誤りがあります。')->withInput();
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
