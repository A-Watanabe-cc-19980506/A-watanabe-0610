<?php

namespace App\Http\Controllers\user\registration;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegistrationController extends Controller
{
    public function registView()
    {
        return view('user.registration.registration');
    }
}
