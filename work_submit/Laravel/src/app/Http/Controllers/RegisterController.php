<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
  /** 入力フォーム */
  public function showRegister()
  {
    return view('auth.register');
  }

  /** 入力確認（検証→セッション保存→確認画面表示） */
  public function confirm(RegisterRequest $request)
  {
    $validated = $request->validated();
    // 確認画面用にセッション保持（パスワード含むが表示はしない）
    session(['register_data' => $validated]);

    return view('auth.register-confirm', ['validatedData' => $validated]);
  }

  /** 戻る（oldに値を戻し、パスワードのみクリア） */
  public function back()
  {
    $data = session('register_data', []);
    if (!$data) {
      return redirect()->route('register.show');
    }
    unset($data['password']); // パスワードはリセット
    return redirect()->route('register.show')->withInput($data);
  }

  /** 完了（登録処理＋完了画面表示）※POST /register/complete */
  public function complete(Request $request)
  {
    $data = session('register_data');
    if (!$data) {
      return redirect()->route('register.show')->withErrors('セッションが切れました。最初から入力してください。');
    }

    $user = User::create([
      'last_name_kana'   => $data['last_name_kana'],
      'first_name_kana'  => $data['first_name_kana'],
      'last_name_kanji'  => $data['last_name_kanji'],
      'first_name_kanji' => $data['first_name_kanji'],
      'email'            => $data['email'],
      'password'         => Hash::make($data['password']),
    ]);

    Auth::login($user);
    session()->forget('register_data');

    return view('auth.register-complete');
  }
}