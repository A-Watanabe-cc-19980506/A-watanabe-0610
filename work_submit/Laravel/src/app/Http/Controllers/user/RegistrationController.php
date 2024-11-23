<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\ConfirmUserRequest;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
  // ユーザー登録画面を表示する
  public function index(Request $request)
  {
    $registration_data = $request->session()->get('registration_data', []);
    return view('user.registration.index', compact('registration_data'));
  }

  // 登録内容確認画面を表示する
  public function confirm(ConfirmUserRequest $request)
  {
    $registration_data = $request->all();
    $request->session()->put('registration_data', $request->all());
    return view('user.registration.confirm', compact('registration_data'));
  }

  // 登録完了画面を表示し、ユーザー情報をデータベースに保存する
  public function completed(ConfirmUserRequest $request)
  {
    $user = new User();
    $user->last_name_kana = $request->last_name_kana;
    $user->first_name_kana = $request->first_name_kana;
    $user->last_name_kanji = $request->last_name_kanji;
    $user->first_name_kanji = $request->first_name_kanji;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->role = 0;
    $user->save();
    $request->session()->forget('registration_data');
    return view('user.registration.completed');
  }
}