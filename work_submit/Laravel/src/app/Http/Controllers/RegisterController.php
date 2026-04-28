<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterFormRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // 入力画面
    public function register(Request $request)
    {
        $data = $request->session()->get('form', []);
        return view('register', compact('data'));
    }

    // 確認画面
    public function confirm(RegisterFormRequest $request)
    {
        $data = $request->validated();

        $sessionData = $data;
        unset($sessionData['password']);

        $request->session()->put('form', $sessionData);

        return view('confirm', compact('data'));
    }

    // 完了画面
    public function complete(Request $request)
    {
        $data = $request->all();

        User::create([
            'last_name_kana'  => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji'=> $data['first_name_kanji'],
            'email'           => $data['email'],
            'password'        => Hash::make($data['password']),
            'role'            => 0, 
        ]);

        $request->session()->forget('form');

        return view('complete');
    }
}