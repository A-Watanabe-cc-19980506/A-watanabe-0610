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
    
            // 'last_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            // 'first_name_kana' => 'required|max:30|regex:/^[ァ-ヶー]+$/u',
            // 'last_name_kanji' => 'required|max:30',
            // 'first_name_kanji' => 'required|max:30',
            // 'email' => 'required|email|unique:users,email',
            // 'password' => 'required|min:7|max:50|' //confirmed
        // $request->session()->put('signup_data', $validated);
        // return view('sign-up.confirm', [
        //     'data' => $validated
        // ]);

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
            'role' => 0,
        ]);

        $request->session()->forget('signup_data');
        return view('sign-up.complete');
    }
}
