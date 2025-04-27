<?php

namespace App\Http\Controllers;

use App\Http\Requests\complete;
use App\Http\Requests\LoginAuthRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CompleteController extends Controller
{
    //

    public function complete()
    {    
      //dd(session() -> get('password'));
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
