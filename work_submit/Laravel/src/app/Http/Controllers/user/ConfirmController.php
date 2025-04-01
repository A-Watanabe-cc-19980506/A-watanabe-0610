<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConfirmController extends Controller
{
    public function confirm(Request $request)
    {
        $request->validate([
            'last_name_kana' => 'required|max:30|regex:/\A[ァ-ヴー]+\z/u',
            'first_name_kana' => 'required|max:30|regex:/\A[ァ-ヴー]+\z/u',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|between:7,50',
        ]);

        $user_register = [
            'last_name_kana'=> $request["last_name_kana"],
            'first_name_kana' =>$request["first_name_kana"],
            'last_name_kanji' => $request["last_name_kanji"],
            'first_name_kanji' => $request["first_name_kanji"],
            'email' => $request["email"],
            'password' => $request["password"],
        ];



        return view('user.login.confirm' ,compact('user_register'));
    }
}
