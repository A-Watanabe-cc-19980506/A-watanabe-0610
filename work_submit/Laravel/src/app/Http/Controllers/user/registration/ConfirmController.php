<?php

namespace App\Http\Controllers\user\registration;

use Illuminate\Http\Request;
use App\Http\Requests\RegistUserRequest;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;

class ConfirmController extends Controller
{
    public function postValidates(RegistUserRequest $request)
    {
        session()->put([
            'last_name_kana' => $_POST['last_name_kana'],
            'first_name_kana' => $_POST['first_name_kana'],
            'last_name_kanji' => $_POST['last_name_kanji'],
            'first_name_kanji' => $_POST['first_name_kanji'],
            'email' => $_POST['email'],
            'password' => $_POST['password']]);
        return view('user.registration.confirm');
    }
}