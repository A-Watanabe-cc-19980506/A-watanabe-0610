<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
     
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana' => 'required|max:30',
            'first_name_kana' => 'required|max:30',
            'last_name_kanji' => 'required|max:30',
            'first_name_kanji' => 'required|max:30',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        return view('auth.register_confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        return view('auth.register_complete');
    }
}