<?php

namespace App\Http\Controllers\register;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SignUpRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class SignUpController extends Controller
{
    public function sign_up(){
        return view('register.sign_up');
    }

    public function confirm(SignUpRequest $request)
    {
        session([
            'last_name_kana' => $request->input('last_name_kana'),
            'first_name_kana' => $request->input('first_name_kana'),
            'last_name_kanji' => $request->input('last_name_kanji'),
            'first_name_kanji' => $request->input('first_name_kanji'),
            'email' => $request->input('email'),
            'password' => $request->input('password'), 
        ]);

        return view('register.confirm', ['validated' => $request->validated()]);
    }

    public function back(Request $request)
    {
        return redirect()->route('register.sign_up')->withInput([
            'last_name_kana' => session('last_name_kana'),
            'first_name_kana' => session('first_name_kana'),
            'last_name_kanji' => session('last_name_kanji'),
            'first_name_kanji' => session('first_name_kanji'),
            'email' => session('email'),
        ]);
    }

    public function complete(Request $request)
    {
        User::create([
            'last_name_kana' => session('last_name_kana'),
            'first_name_kana' => session('first_name_kana'),
            'last_name_kanji' => session('last_name_kanji'),
            'first_name_kanji' => session('first_name_kanji'),
            'email' => session('email'),
            'password' => Hash::make(session('password')),
            'role' => 0,
        ]);

        session()->forget([
            'last_name_kana',
            'first_name_kana',
            'last_name_kanji',
            'first_name_kanji',
            'email',
            'password',
        ]);

        return view('register.complete');
    }
}
