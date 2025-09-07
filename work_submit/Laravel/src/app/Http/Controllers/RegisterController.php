<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    /**
     * 新規会員登録フォームを表示します。
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * 入力値を検証し、確認画面を表示します。
     *
     * @param  \App\Http\Requests\RegisterRequest  $request
     * @return \Illuminate\Contracts\View\View
     */
    public function confirm(RegisterRequest $request)
    {
        // RegisterRequest によってバリデーション済み
        $validatedData = $request->validated();

        return view('auth.register-confirm', compact('validatedData'));
    }

    /**
     * ユーザーを作成し、ログイン後に完了画面へリダイレクトします。
     *
     * @param  \App\Http\Requests\RegisterRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function create(RegisterRequest $request)
    {
        $user = User::create([
            'last_name_kana'   => $request->last_name_kana,
            'first_name_kana'  => $request->first_name_kana,
            'last_name_kanji'  => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('register.complete');
    }

    /**
     * 会員登録完了画面を表示します。
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function complete()
    {
        return view('auth.register-complete');
    }
}
