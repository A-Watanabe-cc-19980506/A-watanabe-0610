<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    //
    public function register(){
        return view('register');
      }

    public function confirm(RegistUserRequest $request){

      $last_name_kana = $request -> input('last_name_kana');
      $first_name_kana = $request -> input('first_name_kana');
      $last_name_kanji = $request -> input('last_name_kanji');
      $first_name_kanji = $request -> input('first_name_kanji');
      $email = $request -> input('email');
      $password = $request -> input('password');
      
      $request -> session() -> put('last_name_kana',$last_name_kana);
      $request -> session() -> put('first_name_kana',$first_name_kana);
      $request -> session() -> put('last_name_kanji',$last_name_kanji);
      $request -> session() -> put('first_name_kanji',$first_name_kanji);
      $request -> session() -> put('email',$email);
      $request -> session() -> put('password',$password);
      
      return view('confirm',compact('last_name_kana','first_name_kana','last_name_kanji','first_name_kanji','email','password'));
    }

    public function complete()
    {    
      User::create([
        "last_name_kana" =>  session() -> get('last_name_kana'),
        "first_name_kana" => session() -> get('first_name_kana'),
        "last_name_kanji" => session() -> get('last_name_kanji'),
        "first_name_kanji" => session() -> get('first_name_kanji'),
        "email" => session() -> get('email'),
        "password" => Hash::make(session() -> get('password')),
        "role" => 0
      ]);

      return view('complete');
    }
}
