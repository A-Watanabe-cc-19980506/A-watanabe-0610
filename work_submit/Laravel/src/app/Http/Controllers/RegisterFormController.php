<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistMemberRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterFormController extends Controller
{
    // 送信処理
    public function confirm(RegistMemberRequest $request)
    {
        $formItems = ['last_name_kana', 'first_name_kana', 'last_name_kanji', 'first_name_kanji', "email", "password"];
        $input = $request->only($formItems);
        $request->session()->put('form_input',$input);
        
        return view('register/confirm',compact('input'));
    }

    // 会員登録処理
    public function complete(Request $request)
    {
        $input = $request->session()->get('form_input');

        if (!$input) {
            return redirect()->route('register.input');
        }

        User::create([
            'last_name_kana' => $input['last_name_kana'],
            'first_name_kana' => $input['first_name_kana'],
            'last_name_kanji' => $input['last_name_kanji'],
            'first_name_kanji' => $input['first_name_kanji'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'role' => User::ROLE['user'],
        ]);
        
        $request->session()->forget("form_input");

        return view('register/complete');
    }
}
