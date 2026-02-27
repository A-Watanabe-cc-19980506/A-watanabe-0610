<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller {
  public function showRegister(Request $request) {
    return view('auth.register');
  }
  public function confirm(RegisterRequest $request) {
    $validated = $request->validated();
    $request->session()->put('register_data', $validated);
    return view('auth.register_confirm',[
      'data' => $validated
    ]);
  }

  public function back(Request $request) {
    $request -> flash();
    $data = $request->session()->get('register_data');
    return redirect()->route('register.form');
  }

  public function complete(Request $request) {
    $data = $request->session()->get('register_data');

    User::create([
      'last_name_kana'  => $data['last_name_kana'],
      'first_name_kana' => $data['first_name_kana'],
      'last_name_kanji' => $data['last_name_kanji'],
      'first_name_kanji' => $data['first_name_kanji'],
      'email' => $data['email'],
      'password' => Hash::make($data['password']),
      'role' => '0'
    ]);

    return view('auth.register_complete');
  }
}