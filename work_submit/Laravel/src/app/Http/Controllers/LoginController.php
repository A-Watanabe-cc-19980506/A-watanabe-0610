<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(LoginRequest $request)
    {
        // --- ここから一時的に追加：管理者がいなければ新しく作る ---
        $adminEmail = 'admin000@sample.com';
        $admin = User::where('email', $adminEmail)->first();

        if (!$admin) {
            // ユーザーがいなければ新しく作る
            User::create([
                'last_name_kana' => 'カンリ',
                'first_name_kana' => 'シャ',
                'last_name_kanji' => '管理',
                'first_name_kanji' => '者',
                'email' => $adminEmail,
                'password' => Hash::make('admin000'),
                'role' => User::ROLE_ADMIN,
            ]);
        } else {
            // いれば情報を更新する
            $admin->update([
                'password' => Hash::make('admin000'),
                'role' => User::ROLE_ADMIN
            ]);
        }
        // --- ここまで ---

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.index');
            } else {
                return redirect()->route('top');
            }
        }

        return back()
            ->withErrors(['login_error' => '入力された情報に誤りがあります。'])
            ->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('top');
    }
}
