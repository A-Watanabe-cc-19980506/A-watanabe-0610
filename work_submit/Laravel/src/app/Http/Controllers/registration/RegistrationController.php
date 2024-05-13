<?php

namespace App\Http\Controllers\registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\ConfirmUserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    //
    public function index()
    {
      // 会員登録画面を表示する
      return view('registration.index');
    }

  // 登録確認画面を表示する
  public function confirm(ConfirmUserRequest $request)
  {
    $last_name_kana = $request->last_name_kana;
    $first_name_kana = $request->first_name_kana;
    $last_name_kanji = $request->last_name_kanji;
    $first_name_kanji = $request->first_name_kanji;
    $email = $request->email;
    $password = Hash::make($request->password);
    

    // フォームデータをセッションに保存
    Session::flashInput([
      'last_name_kana' => $last_name_kana,
      'first_name_kana' => $first_name_kana,
      'last_name_kanji' => $last_name_kanji,
      'first_name_kanji' => $first_name_kanji,
      'email' => $email,
  ]);
      
    return view('registration.confirm', compact('last_name_kana', 'first_name_kana', 'last_name_kanji', 'first_name_kanji', 'email', 'password'));
  }

  // 登録完了画面を表示する
  public function completed(Request $request){
    $users = new User();
    $users->last_name_kana = $request->last_name_kana;
    $users->first_name_kana = $request->first_name_kana;
    $users->last_name_kanji = $request->last_name_kanji;
    $users->first_name_kanji = $request->first_name_kanji;
    $users->email = $request->email;
    $users->password = $request->password;
    $users->role = 0;
    $users->save();
    return view('registration.completed');
  }
}
