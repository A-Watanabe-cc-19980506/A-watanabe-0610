<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();
        $request->session()->put('register_data', $validated);

        return redirect()->route('register.confirm.show');
    }

    public function showConfirmation(Request $request)
    {
        $data = $request->session()->get('register_data');

        if (!$data) {
            return redirect()->route('register.show');
        }

        if ($request->query('back') === 'true') {
            return redirect()->route('register.show')->withInput($data);
        }
        return view('auth.confirm', ['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $request->session()->get('register_data');

        if (!$data) {
            return redirect()->route('register.show');
        }

        User::create([
            'last_name_kana'  => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_GENERAL,
        ]);

        $request->session()->forget('register_data');

        return view('auth.complete');
    }
}
