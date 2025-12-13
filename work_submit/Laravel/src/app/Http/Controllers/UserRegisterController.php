<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistUserRequest;

class UserRegisterController extends Controller
{
    
    public function confirm(RegistUserRequest $request)
    {
        $validated = $request->validated();
        $masked = $validated;
        $masked['password'] = '●●●●●●●';

        session(['register_data' => $validated]);

        return view('user.register_confirm', compact('masked'));
    }

    public function complete(Request $request)
    {
        $data = session('register_data');

        \App\Models\User::create([
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 0, 
        ]);

        session()->forget('register_data');

        return view('user.register_complete');
    }
}

