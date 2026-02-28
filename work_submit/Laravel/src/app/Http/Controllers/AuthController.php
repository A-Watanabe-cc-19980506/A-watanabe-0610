<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        if (Auth::attempt($validated)) {

            $request->session()->regenerate();

            if (Auth::user()->role == 1) {
                return redirect()->route('admin.index');
            }
                return redirect()->route('main');
        }

        return back()->withErrors(
            [
                'email' => '入力された情報に誤りがあります。',
            ]
        )->onlyInput('email');
    }

    public function showLogout()
    {
        return view('auth.logout');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('main');
    }
}
