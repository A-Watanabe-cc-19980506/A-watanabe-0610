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

class LoginController extends Controller{
    public function showHomePage()
    {
        return view('shop');
    }

    public function showLoginForm()
    {
        return view('login'); 
    }

    public function loginCheck()
    {
        // 1. ログイン状態の確認
        if (auth()->check()) {
            return view('shop', ['user' => auth()->user()]);
        }
        // ログインしていない場合はログインフォームを表示
        return view('login');
    }
    
    public function login(LoginProductRequest $request){

        // 2. 認証試行
        if (Auth::attempt($request->only('email','password'), $request->boolean('remember'))) {
            $request->session()->regenerate(); // セッションID再生成

            $user = Auth::user();

            // 3. 役割に応じたリダイレクト
            if ($user->role == '1') {
                return redirect()->route('admin.index'); // 管理者用トップページへ
            } elseif ($user->role == '0') {

              return view('shop', ['user' => $user])
                ->with('success_message', 'ログインしました。'); // ユーザー用トップページへ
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
        return view('shop')->with('success_message', 'ログアウトしました。');
    }
}

