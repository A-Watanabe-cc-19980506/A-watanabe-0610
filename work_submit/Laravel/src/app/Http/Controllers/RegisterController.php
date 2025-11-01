<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register.form'); 
    }

    public function confirm(UserRegisterRequest $request)
    {
        $data = $request->validated(); 

        $request->session()->put('form_input', $data);

        $data['password'] = '';

        return view('register.confirm', compact('data'));
    }

    public function complete(Request $request)
    {
        $data = $request->session()->get('form_input');
        if (!$data) {
            return redirect()->route('register')->with('error', '入力データがありません。再度登録してください。');
        }

        $user = new User();
        $user->last_name_kana   = $data['last_name_kana'];
        $user->first_name_kana  = $data['first_name_kana'];
        $user->last_name_kanji  = $data['last_name_kanji'];
        $user->first_name_kanji = $data['first_name_kanji'];
        $user->email            = $data['email'];
        $user->password         = Hash::make($data['password']); 
        $user->role             = User::ROLE_USER;
        $user->save();

        $request->session()->forget('form_input');

        return view('register.complete');
    }

    public function back(Request $request)
    {
        return redirect()
            ->route('register')
            ->withInput($request->all());
    }
}