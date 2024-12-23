<?php

namespace App\Http\Controllers\user\registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class CompleteController extends Controller
{
    public function register(Request $request)
    {
        if($request->input('back') == 'back')
        {
            return redirect('/registration')->withInput();
        }

        $user_data = $request->session()->all();
        DB::table('users')->insert
        ([
            'last_name_kana' => $user_data['last_name_kana'],
            'first_name_kana' => $user_data['first_name_kana'],
            'last_name_kanji' => $user_data['last_name_kanji'],
            'first_name_kanji' => $user_data['first_name_kanji'],
            'email' => $user_data['email'],
            'password' => Hash::make($user_data['password']),
            'role' => 0,
        ]);
        return view('user.registration.complete');
    }
}
