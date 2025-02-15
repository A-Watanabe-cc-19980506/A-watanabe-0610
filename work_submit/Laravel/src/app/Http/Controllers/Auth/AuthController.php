<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // ← Userモデルのuse宣言を追加
use Illuminate\Support\Facades\Hash; // パスワードのハッシュ化に必要
use App\Http\Requests\AuthenticateRequest;

class AuthController extends Controller
{
    /**
     * ログイン画面を表示
     */
    public function showLoginForm()
    {
        return view('auth.login'); // `resources/views/auth/login.blade.php` を表示
    }

    /**
     * ログイン処理
     */
    public function login(Request $request)
    {
        // バリデーション
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // 認証処理
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->intended('/リダイレクト先？'); // 成功時 `/home` へリダイレクト
        }

        // 認証失敗時
        return back()->withErrors(['email' => '違う'])->withInput();
    }

    /**
     * ログアウト処理
     */
    public function logout()
    {
        Auth::logout();
        return redirect('/login'); // ログアウト後、ログイン画面へ
    }

    public function showRegister()
    {
        $input = session('register_input', []);
        return view('auth.register', compact('input'));
    }

    public function showConfirm()
    {
        // セッションからデータを取得
        $input = session('register_input');
    
    
        // register_confirm ビューにデータを渡す
        return view('auth.register_confirm', compact('input'));
    }


    public function registerConfirm(AuthenticateRequest $request)
    {
        $request->validate([
            'last_name_kanji' => 'required|string|max:255',
            'first_name_kanji' => 'required|string|max:255',
            'last_name_kana' => 'required|string|max:255',
            'first_name_kana' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            ]);

            $validatedData = $request->validated();
            if ($validatedData->fails()) { // バリデーションエラーがあるなら、
                return back()   // 前の画面にリダイレクト
                    ->withInput();
            }
            
        
            return redirect()->route('register_confirm');

    }

    public function registerComplete(Request $request)
    {

        $user = User::create([
            'last_name_kanji' => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'last_name_kana' => $request->last_name_kana,
            'first_name_kana' => $request->first_name_kana,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 0,
        ]);

        return redirect()->route('register_complete');
    }

    public function showRegisterComplete()
    {
        return view('auth.register_complete');
    }
}
