<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistUserRequest;

class ConfirmController extends Controller
{
    public function confirm(RegistUserRequest $request){

        $last_name_kana = $request -> input('last_name_kana');
        $first_name_kana = $request -> input('first_name_kana');
        $last_name_kanji = $request -> input('last_name_kanji');
        $first_name_kanji = $request -> input('first_name_kanji');
        $email = $request -> input('email');
        $password = $request -> input('password');
        //dd($last_name_kana,$first_name_kana,$last_name_kanji,$first_name_kanji,$email,$password);
        $request -> session() -> put('last_name_kana',$last_name_kana);
        $request -> session() -> put('first_name_kana',$first_name_kana);
        $request -> session() -> put('last_name_kanji',$last_name_kanji);
        $request -> session() -> put('first_name_kanji',$first_name_kanji);
        $request -> session() -> put('email',$email);
        $request -> session() -> put('password',$password);
        
        return view('confirm',compact('last_name_kana','first_name_kana','last_name_kanji','first_name_kanji','email','password'));
    }
}