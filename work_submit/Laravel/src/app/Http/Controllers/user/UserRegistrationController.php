<?php

namespace App\Http\Controllers\user;

use Illuminate\Http\Request;
use App\Http\Requests\RegistUserRequest;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserRegistrationController extends Controller
{
    public function registView()
    {
        return view('user.registration.registration');
    }

    public function postValidates(RegistUserRequest $request)
    {
        session()->put([
            'last_name_kana' => $_POST['last_name_kana'],
            'first_name_kana' => $_POST['first_name_kana'],
            'last_name_kanji' => $_POST['last_name_kanji'],
            'first_name_kanji' => $_POST['first_name_kanji'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
        ]);
        return view('user.registration.confirm');
    }

    public function complete(Request $request)
    {
        if($request->input('back') == 'back')
        {
            return redirect('/registration')->withInput();
        }

        $user_data = $request->session()->all();
        DB::table('users')->insert([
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
