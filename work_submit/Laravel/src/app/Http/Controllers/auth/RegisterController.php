<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function confirm(RegisterRequest $request) 
    {
        $request->session()->put('form_data', $request->all());

        return view('auth.confirm', ['validated' => $request->validated()]);
    }
    public function complete(Request $request) 
    {
        $formData = $request->session()->get('form_data');

        if (!$formData) {
            return redirect()->route('auth.register')->withErrors('データが見つかりません。');
        }

        $role = 0;

        User::create([
            'last_name_kana'   => $formData['last_name_kana'],
            'first_name_kana'  => $formData['first_name_kana'],
            'last_name_kanji'  => $formData['last_name_kanji'],
            'first_name_kanji' => $formData['first_name_kanji'],
            'email'            => $formData['email'],
            'password'         => Hash::make($formData['password']),
            'role'             => $role,
        ]);

        $request->session()->forget('form_data');

        return view('auth.complete', [
            'last_name_kana'   => $formData['last_name_kana'],
            'first_name_kana'  => $formData['first_name_kana'],
            'last_name_kanji'  => $formData['last_name_kanji'],
            'first_name_kanji' => $formData['first_name_kanji'],
            'email'            => $formData['email'],
        ]);
    }
}

