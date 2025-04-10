<?php

namespace App\Http\Controllers;

use App\Http\Requests\validation;
use App\Rules\DupEmailRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class loginController extends Controller
{
    //ログイン画面表示
    public function login()
    { 
      if (Auth::check()) {
        return redirect()->route('screen');
      }
      return view('Auth.login');
    }
    //ログイン実施
    public function postlogin(Request $request)
    {
      $rules = [
        'email'=>['required','email'],
        'password'=>['required'],
      ];
      $message = [
        'email.required' => 'メールアドレスは必須です。',
        'password.required' => 'パスワードは必須です。',
      ];
      $validator = Validator::make($request->all(),$rules,$message);

      if($validator->fails()){
        return redirect()->back()
        ->withErrors($validator)
        ->withInput();
      }
      $credentials = $request->only('email', 'password');

      if (Auth::attempt($credentials)) {
        $user = Auth::user();
        if ($user->role === 1) {
          return redirect()->route('admin.index');
        }else{
          return redirect()->route('top');  
        }
      } else {
        return redirect()->back()->withErrors([
         'credentials' => '入力された情報に誤りがあります。',
        ])->withInput();
      }

    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('top');
    }
    public function screen()
    {
      return view('Auth.logout');
    }

   
}
