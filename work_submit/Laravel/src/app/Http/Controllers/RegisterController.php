<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
  public function register()
  {
    return view('register');
  }

  public function confirm(RegisterRequest $request)
  {
    $validated = $request->validated();

    $request->session()->put('register_data', $validated);
    return view('confirm', ['data' => $validated]);
  }

  public function complete(Request $request)
  {
    $data = $request->session()->get('register_data');
    if (!$data) {
      return redirect()->route('register');
    }


    User::create([
      'last_name_kana' => $data['last_name_kana'],
      'first_name_kana' => $data['first_name_kana'],
      'last_name_kanji' => $data['last_name_kanji'],
      'first_name_kanji' => $data['first_name_kanji'],
      'email' => $data['email'],
      'password' => Hash::make($data['password']),
      'role' => User::ROLE_GENERAL, // 一般ユーザー
    ]);
    $request->session()->forget('register_data');
    return view('complete');
  }
}

