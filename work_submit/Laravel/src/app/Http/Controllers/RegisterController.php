<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        $data = session('register_data', []);
        session()->forget('register_data');
        return view('auth.register', compact('data'));
    }

    public function confirm(RegistUserRequest $request)
    {
        $validated = $request->validated();
        session(['register_data' => $validated]);
        return view('auth.register_confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = session('register_data');

        if (!$data) {
            return redirect()->route('register')->withErrors('セッションが切れました。もう一度入力してください。');
        }

        User::create([
            'last_name_kana' => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_USER,
        ]);

        session()->forget('register_data');

        return view('auth.register_complete');
    }

    public function back()
    {
        $data = session('register_data', []);
        return redirect()->route('register')->withInput($data);
    }
}