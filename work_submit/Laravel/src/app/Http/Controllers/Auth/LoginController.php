<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginProductRequest; 

class LoginController extends Controller{
    public function showHomePage()
    {
        return view('shop');
    }

    public function loginCheck()
    {
        // 1. ログイン状態の確認
        if (auth()->check()) {
            return view('shop', ['user' => auth()->user()]);
        }
        return view('login');
    }
    
    public function login(LoginProductRequest $request){

        // 2. 認証試行
        if (Auth::attempt($request->only('email','password'), $request->boolean('remember'))) {
            $request->session()->regenerate(); // セッションID再生成

            $user = Auth::user();

            if ($user->role == User::ROLE_ADMIN || $user->role == '1') {
                return redirect()->route('admin.index');
            } elseif ($user->role == User::ROLE_USER || $user->role == '0') {
                Log::info('ログイン成功: ' . $user->email);
              return redirect()->route('shop')
                ->with('success_message', 'ログインしました。');
            }

        } else {
            // 4. 認証失敗時の処理
            Log::warning('ログイン失敗: ' . $request->email);
            return redirect()->route('login')
                ->withErrors(['passwordCheck' => '入力された情報に誤りがあります。'])
                ->withInput();
        }

    }
    public function showLoginPage()
    {
        if (Auth::check()) {
        return redirect()->route('logout.page');
      }
      return view('login'); 
    }
    /**
    * ログアウト処理
    */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return view('shop')->with('success_message', 'ログアウトしました。');
    }
}

