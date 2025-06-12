<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegistMemberRequest;

class RegisterFormController extends Controller
{
    public function confirm(RegistMemberRequest $request)
    {
        // 送信処理
        $formItems = ['last_name_kana', 'first_name_kana', 'last_name_kanji', 'first_name_kanji', "email", "password"];
        $input = $request->only($formItems);
        $request->session()->put('form_input',$input);
        
        return view('register/confirm',['input'=>$input]);
    }

    public function complete(Request $request)
    {
        // 登録処理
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
            'role' => 0,
        ]);
        $request->session()->forget("form_input");

        return redirect()->route('register.showComplete');
    }
}
