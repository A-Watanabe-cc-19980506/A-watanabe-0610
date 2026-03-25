<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SignUpStoreRequest;
use App\Models\User;

class SignUpController extends Controller
{
    public function showSignupForm()
    {
        return view('sign-up.sign-up');
    }

    public function confirm(SignUpStoreRequest $request)
    {
        session()->put('signup_data', $request->validated());

        $signupData = session('signup_data');
        return view('sign-up.confirm', compact('signupData'));
    }
    
    public function complete(Request $request)
    {
        $data = $request->session()->get('signup_data');
        
        if(!$data) {
            return redirect()->route('sign-up.showSignupForm');
        }
        
        $user =User::create([
            'last_name_kana' => $data['last_name_kana'],
            'first_name_kana' => $data['first_name_kana'],
            'last_name_kanji' => $data['last_name_kanji'],
            'first_name_kanji' => $data['first_name_kanji'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => User::ROLE_GENERAL,
        ]);

        $request->session()->forget('signup_data');
        return view('sign-up.complete');
    }
}
