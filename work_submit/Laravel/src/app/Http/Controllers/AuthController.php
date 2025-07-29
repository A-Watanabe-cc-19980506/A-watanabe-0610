<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ログイン画面を表示
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ログイン処理を実行
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ],
        [
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'password.required' => 'パスワードは必須です。',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 1) { // 管理ユーザーの場合 (roleが1)
                return redirect()->route('admin.index');
            } else { // 一般ユーザーの場合 (roleが0)
                return redirect()->route('home');
            }
        }

        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ])->onlyInput('email');
    }

    // ログアウト処理を実行
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home'); 
    }

    // 新規会員登録画面を表示
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 会員登録フォームからの確認画面への処理
    public function confirm(Request $request)
    {
        $request->validate([
            'last_name_kana'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana'=>['required','max:30','regex:/^[ァ-ヶー]+$/u'],
            'last_name_kanji'=>['required','max:30'],
            'first_name_kanji'=>['required','max:30'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                }),
            ],
            'password' => ['required','min:7','max:50'],
        ],
        [
            'last_name_kana.required' => 'セイは必須です。',
            'last_name_kana.max' => 'セイは30文字以下で入力してください。',
            'last_name_kana.regex' => 'セイは全角カタカナで入力してください。',

            'first_name_kana.required' => 'メイは必須です。',
            'first_name_kana.max' => 'メイは30文字以下で入力してください。',
            'first_name_kana.regex' => 'メイは全角カタカナで入力してください。',

            'last_name_kanji.required' => '姓は必須です。',
            'last_name_kanji.max' => '姓は30文字以下で入力してください。',

            'first_name_kanji.required' => '名は必須です。',
            'first_name_kanji.max' => '名は30文字以下で入力してください。',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => 'メールアドレスの形式が正しくありません。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',

            'password.required' => 'パスワードは必須です。',
            'password.min' => 'パスワードは7~50文字で入力してください。',
            'password.max' => 'パスワードは7~50文字で入力してください。',
        ]);

        $data = $request->all();
        $request->flash();
        return view('auth.confirm', compact('data'));
    }

    // 会員登録完了処理
    public function complete(Request $request)
    {
        $data = $request->all();
        $data['password'] = Hash::make($data['password']);
        try {
            User::create([
                'name' => $data['last_name_kanji'] . $data['first_name_kanji'],
                'email' => $data['email'],
                'password' => $data['password'],
                'last_name_kana' => $data['last_name_kana'],
                'first_name_kana' => $data['first_name_kana'],
                'last_name_kanji' => $data['last_name_kanji'],
                'first_name_kanji' => $data['first_name_kanji'],
                'role' => 0,
            ]);
            return view('auth.complete');
        } catch (\Exception $e) {
            return redirect()->route('register')->withErrors(['error' => '登録に失敗しました。']);
        }
    }
}