<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
  public function showLoginForm()
  {
    if (Auth::check()) {
      return view('auth.logout'); // 認証済みならログアウト画面
    }
    return view('auth.login');     // 未ログインならログイン画面
  }

  public function login(LoginRequest $request)
  {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
      $request->session()->regenerate();

      $role = auth()->user()->role;
      if ($role === User::ROLE_ADMIN) {
        return redirect()->route('admin.index');
      }
      return redirect()->route('dashboard');
    }

    return back()->withErrors([
      'email' => 'メールアドレスまたはパスワードが正しくありません。',
    ])->onlyInput('email');
  }

  public function logout(\Illuminate\Http\Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
  }
}