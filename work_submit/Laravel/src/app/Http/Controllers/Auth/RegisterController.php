<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest; 

class RegisterController extends Controller
{
    // 入力画面表示
    public function showRegistrationForm()
    {
        $data = session('form_data', []);
        return view('auth.register', compact('data'));
    }

    // 確認画面
    public function confirm(RegisterRequest $request) 
    {
        session(['form_data' => $request->all()]);

        $data = $request->all();

        return view('auth.confirm', compact('data'));
    }

    // 登録処理
    public function store(RegisterRequest $request)
    {
        User::create([
            'last_name_kanji' => $request->sei,
            'first_name_kanji' => $request->mei,
            'last_name_kana' => $request->sei_kana,
            'first_name_kana' => $request->mei_kana,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 0
        ]);

        session()->forget('form_data');

        return redirect('/register/complete');
    }

    // 完了画面
    public function complete()
    {
        return view('auth.complete');
    }
}