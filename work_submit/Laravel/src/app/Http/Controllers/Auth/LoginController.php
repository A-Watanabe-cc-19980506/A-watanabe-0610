<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 認証用
use Illuminate\Support\Facades\Validator; // バリデーション用
use Illuminate\Validation\ValidationException; // バリデーション例外用
use Illuminate\Support\Facades\Log; // ログ出力用
use App\Models\User; // ユーザーモデル
use Illuminate\Support\Facades\Hash; // ハッシュ化用
use App\Http\Requests\LoginProductRequest; // リクエストバリデーション用

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); 
    }
    
    public function login(LoginProductRequest $request){

        // 1. 入力値のバリデーション
        $rules_login = $request->rules();
        $messages_login = $request->messages();

        $valid_login = Validator::make($request->all(), $rules_login, $messages_login);
        
        if ($valid_login->fails()) {
            return redirect()->route('login')
                ->withErrors($valid_login)
                ->withInput();
        }

        // 2. 認証試行
        if (Auth::attempt($request->only('email','password'), $request->boolean('remember'))) {
            $request->session()->regenerate(); // セッションID再生成

            $user = Auth::user();

            // 3. 役割に応じたリダイレクト
            if ($user->role == '1') {
                return redirect()->route('admin.check'); // 管理者用トップページへリダイレクト
            } elseif ($user->role == '0') {

                return redirect()->route('shop'); // 一般ユーザー用のページへリダイレクト
            }

        } else {
            // 4. 認証失敗時の処理
            Log::warning('ログイン失敗: ' . $request->email);
            return redirect()->route('login')
                ->withErrors(['passwordCheck' => '入力された情報に誤りがあります。'])
                ->withInput();
        }

    }

    /**
    * ログアウト処理
    */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('guestShop'); // ログアウト後のリダイレクト先
    }
}

