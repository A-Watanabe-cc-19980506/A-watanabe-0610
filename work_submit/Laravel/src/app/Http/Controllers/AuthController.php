<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SignupFormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    // ログインフォームを表示する
    public function showLoginForm() {
        return view('auth.login');
    }

    // ログイン処理
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (optional(Auth::user())->isAdmin()) {
                return redirect()->route('admin.index');
            }

            return redirect()->route('top');
        }

        return back()->withErrors([
            'email' => '入力された情報に誤りがあります。',
        ])->withInput();
    }

    // ログアウト処理
    public function logout() {
        Auth::logout();
        return redirect('/');
    }

    // ユーザー情報入力フォームを表示する
    public function signup() {
        return view('auth.signup');
    }

    // ユーザー情報入力フォームの入力値を確認画面に渡す
    public function confirm(SignupFormRequest $request) {
        $validatedData = $request->validated();

        session(['old_data' => $validatedData]);

        return redirect()->route('auth.showConfirm')->with(['data' => $validatedData]);
    }

    // ユーザー情報確認画面を表示する
    public function showConfirm() {
        $data = session('data');

        if(!$data) {
            return redirect()->route('auth.signup');
        }

        return view('auth.confirm', ['data' => $data]);
    }

    // 確認画面でのフォームの送信を処理する
    public function handleConfirmForm(SignupFormRequest $request) {
        try {
            $action = $request->input('action');
    
            if($action === 'return') {
                $formData = $request->except(['password', '_token', 'action']);
                return redirect()->route("auth.signup")->withInput($formData);
            }

            $validatedData = $request->validated();
            User::create([
                'last_name_kana' => $validatedData['last_name_kana'], 
                'first_name_kana' => $validatedData['first_name_kana'],
                'last_name_kanji' => $validatedData['last_name_kanji'],
                'first_name_kanji' => $validatedData['first_name_kanji'],
                'email' => $validatedData['email'],
                'role' => 0,
                'password' => bcrypt($validatedData['password']), 
            ]);
    
            return redirect()->route('auth.completed');
        } catch(ValidationException $e) {
            return redirect()->route('auth.signup');
        }
    }

    // 登録完了画面を表示する
    public function completed() {
        return view('auth.completed');
    }
}
