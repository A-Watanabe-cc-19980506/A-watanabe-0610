<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegistrationService
{
    public function register(array $input)
    {
        User::create([
            'last_name_kana' => $input['last_name_kana'],
            'first_name_kana' => $input['first_name_kana'],
            'last_name' => $input['last_name'],
            'first_name' => $input['first_name'],
            'email'          => $input['email'],
            'password'       => Hash::make($input['password']),
            'role'           => User::ROLE_USER,
        ]);
    }
}
