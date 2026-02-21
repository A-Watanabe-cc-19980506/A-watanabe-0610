<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }
    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();

        return view('auth.confirm', compact('validated'));
    }
    public function complete(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8',
    ]);

    $user = new User();

    $user->last_name_kana  = $request->last_name_kana;
    $user->first_name_kana = $request->first_name_kana;
    $user->last_name_kanji = $request->last_name_kanji;
    $user->first_name_kanji = $request->first_name_kanji;
    $user->email = $request->email;

    $user->password = Hash::make($request->password);

    $user->role = 0;
    
    $user->save();

    return view('auth.complete');
}
}

