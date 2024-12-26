<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegistrationController extends Controller
{
    public function showIndex()
    {
        return view('registration.index');
    }


    public function confirm(RegistrationRequest $request)
    {
        session()->flashInput($request->all());

        return view("registration.confirm", [
            'index' => $request->all(),
        ]);
    }


    public function completed(Request $request)
    {
        $user = new User;
        $user->last_name_kana = $request->last_name_kana;
        $user->first_name_kana = $request->first_name_kana;
        $user->last_name_kanji = $request->last_name_kanji;
        $user->first_name_kanji = $request->first_name_kanji;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 0;
        $user->save();

        $request->session()->regenerateToken();

        return view("registration.completed");
    }
}
