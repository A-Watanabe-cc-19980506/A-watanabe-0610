<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\User;


class LoginController extends Controller
{
  public function login()
  {
    return view('login');
  }

  // ログアウト画面
  public function logout_show()
  {
    return view('logout');
  }

  public function login_go(LoginRequest $request)
  {
    $request->validate([
      'email' => 'required|email',
      'password' => 'required',
    ]);

    $email = $request->input('email');
    $password = $request->input('password');

    $user_name = [
      'email' => $email,
      'password' => $password,
    ];
    // ログイン
    if (Auth::attempt($user_name))
    {
      $request->session()->regenerate();

      $user = Auth::user();
      if ($user->role == User::ROLE_ADMIN) {
        return redirect('/admin'); // 管理者なら管理画面へ
      } else {
        return redirect('/'); // 一般ユーザーは通常画面へ
      }
    }
    return back()->withErrors([
      'login' => '入力された情報に誤りがあります。',
    ])->withInput();
  }

  // ログアウト
  public function logout(Request $request)
  {
    Auth::logout(); // ログアウト

    $request->session()->invalidate(); // セッション無効化
    $request->session()->regenerateToken(); // CSRFトークン再生成（セキュリティ対策）

    return redirect()->route('top'); // トップページなどへリダイレクト
  }
}
