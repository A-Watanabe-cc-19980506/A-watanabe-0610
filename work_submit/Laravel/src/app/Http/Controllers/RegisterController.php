<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register_index');
    }

    public function confirm(RegisterRequest $request)

    {
        $inputs = $request->all();
        return view('register_confirm', ['inputs' => $inputs]);
    }

    public function complete(Request $request)
    {
        \App\Models\User::create([
            'last_name_kana'   => $request->last_name_kana,
            'first_name_kana'  => $request->first_name_kana,
            'last_name_kanji'  => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email'            => $request->email,
            'password'         => \Illuminate\Support\Facades\Hash::make($request->password),
            'role'             => 0, 
        ]);

        return view('register_complete');
    }
}