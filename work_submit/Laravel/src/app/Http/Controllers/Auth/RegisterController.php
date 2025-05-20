<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;


class RegisterController extends Controller
{
     //会員登録フォームの表示
    public function showRegistrationForm(Request $request)
    {
        if ($request->isMethod('post') && $request->has('back')) {
            session()->flashInput($request->all());
        }
        
        return view('auth.form');
    }

    //確認画面
    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();

        return view('auth.confirm' , ['data' => $validated]);
    }

    //DB登録＋完了画面表示
    public function complete(RegisterRequest $request)
    {
        $validated = $request->validated();

        // ユーザーを保存
        User::create([
            'last_name_kana'    => $validated['last_name_kana'],
            'first_name_kana'   => $validated['first_name_kana'],
            'last_name_kanji'   => $validated['last_name_kanji'],
            'first_name_kanji'  => $validated['first_name_kanji'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => User::ROLE_USER,
        ]);

        return view('auth.complete');
    }
}
