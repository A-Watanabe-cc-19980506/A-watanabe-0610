<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsercompleteController extends Controller
{
    public function usercomplete(Request $request)
    {
        /*
        $user_register = [
            'last_name_kana' => $request["last_name_kana"],
            'first_name_kana' => $request["first_name_kana"],
            'last_name_kanji' => $request["last_name_kanji"],
            'first_name_kanji' => $request["first_name_kanji"],
            'email' => $request["email"],
            'password' => $request["password"],
            'role' => "0"
        ];
     */
        $hashed_password = Hash::make($request["password"]);

        $user = new User();
        $user->last_name_kana = $request["last_name_kana"];
        $user->first_name_kana = $request["first_name_kana"];
        $user->last_name_kanji = $request["last_name_kanji"];
        $user->first_name_kanji = $request["first_name_kanji"];
        $user->email = $request["email"];
        $user->password = $hashed_password;
        $user->role = "0";
        $user->save();
        return view('user.login.complete');
    }
}
