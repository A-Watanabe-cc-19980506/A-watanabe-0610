<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash; 

class RegisterController extends Controller
{
    public function register()
    {
        $data = session('register_form');

        return view('register.register', [
            'data' => $data
        ]);
    }
    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();

        $request->session()->put('register_form', $validated);

        return view('register.confirm', [
            'data' => $validated,
        ]);
    }

    public function complete()
    {
        $data = session('register_form');

        User::create([
            'last_name_kana'   => $data['kana_surname'],
            'first_name_kana'  => $data['kana_name'],
            'last_name_kanji'  => $data['surname'],
            'first_name_kanji' => $data['name'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'role'             => 0,
        ]);

        session()->forget('register_form');
        return view('register.complete');
    }
}
