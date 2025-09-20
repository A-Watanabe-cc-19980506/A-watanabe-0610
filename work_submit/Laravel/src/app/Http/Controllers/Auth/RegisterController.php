<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function confirmation(RegisterRequest $request)
    {
        $validatedData = $request->validated();
        $request->session()->put('register_data', $validatedData); 
        return view('auth.register_confirmation',);
    }

    public function register_back(Request $request)
    {
        $data = $request->except('password');
        $request->flash();
        return redirect()->route('register.back')->withInput($data);
    }

    public function completion(Request $request)
    {
        $data = session('register_data');
        $data['password'] = Hash::make($data['password']);
        $data['role'] =  User::ROLE_USER;

        User::create($data);
        return view('auth.register_completion');
    }
}