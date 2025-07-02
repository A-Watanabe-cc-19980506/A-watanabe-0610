<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterController extends Controller
{
  public function register()
  {
    return view('register');
  }

  public function register_confirm(Request $request)
  {
    $validated = $request->validated();
   
    $request->session()->put('register_data', $validated);
    return redirect()->route('confirm');
  }
// データがなければ登録画面へ戻す
  public function confirm(Request $request)
  {
    if (!$request->session()->has('register_data')) {
      return redirect()->route('register');
    }
    $data = $request->session()->get('register_data');
    return view('confirm', ['data' => $data]);
  }


  public function complete(Request $request)
  {
    $data = $request->session()->get('register_data');      
    if (!$data) {
      return redirect()->route('register');
    }


    User::create([
    'last_name_kana'   => $data['last_name_kana'],
    'first_name_kana'  => $data['first_name_kana'],
    'last_name_kanji'  => $data['last_name_kanji'],
    'first_name_kanji' => $data['first_name_kanji'],
    'email'            => $data['email'],
    'password'         => Hash::make($data['password']),
    'role'             => 0, // 例: 一般ユーザー
    ]);
    $request->session()->forget('register_data');
    return view('complete');
  }
}

