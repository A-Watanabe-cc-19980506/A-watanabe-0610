<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function showRegister()
    {
        return view('registration');
    }

    public function confirm(RegistrationRequest $request)
    {
        $input = $request->except('password');

        session()->put('register_input', $input);

        return view('confirm',[
            'data'=> $request->all ()
            ]);
    }

    public function complete(Request $request)
    {
         User::create([
            'last_name_kana'   => $request->last_name_kana,
            'first_name_kana'  => $request->first_name_kana,
            'last_name_kanji'  => $request->last_name_kanji,
            'first_name_kanji' => $request->first_name_kanji,
            'email'            => $request->email,
            'password'         => Hash::make($request->password),
            'role'             => 0,
        ]);

        session()->forget('register_input');

        return view('complete');
    }
}
