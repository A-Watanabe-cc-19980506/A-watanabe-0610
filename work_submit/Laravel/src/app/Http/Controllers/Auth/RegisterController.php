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
        $data = session('register_data', []);
        return view('auth.register', compact('data'));
    }

    // 確認画面
    public function confirm(RegisterRequest $request) 
    {
        $data = $request->validated();

        $request->session()->put('register_data', $data);

        return view('auth.confirm', compact('data'));
    }

    // 登録処理
    public function store(Request $request)
    {
    $data = $request->session()->pull('register_data');

        if (!$data) {
        return redirect('/register');
        }

        User::create([
            'last_name_kanji' => $data['sei'],
            'first_name_kanji' => $data['mei'],
            'last_name_kana' => $data['sei_kana'],
            'first_name_kana' => $data['mei_kana'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => User::USER
        ]);

        return redirect('/register/complete');
    }

    // 完了画面
    public function complete()
    {
        return view('auth.complete');
    }
}