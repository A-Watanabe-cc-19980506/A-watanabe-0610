<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class RegisterController extends Controller
{
    public function register()
    {
        return view('admin.register');
    }

    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();
        $request->session()->put('form_data', $validated);
        return view('admin.confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $validated = $request->session()->get('form_data');
        if (!$validated) {
            return redirect()->route('register')->with('error', '不正なアクセスです。');
        }

        $request->session()->forget('form_data');

        User::create([
            'last_name_kana'  => $validated['last_name_kana'],
            'first_name_kana' => $validated['first_name_kana'],
            'last_name_kanji' => $validated['last_name_kanji'],
            'first_name_kanji' => $validated['first_name_kanji'],
            'email'           => $validated['email'],
            'password'        => Hash::make($validated['password']),
            'role'            => User::ROLE_USER,
        ]);

        return view('admin.complete');
    }

    public function back(Request $request)
    {
        return redirect()->route('register')->withInput(session('form_data'));
    }
}
