<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }
    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();

        $request->session()->put('register_data', $validated);

        $viewData = $validated;
        unset($viewData['password']);

        return view('auth.confirm', compact('viewData'));
    }
    public function complete(RegisterRequest $request)
    {

        $user = new User();

        $user->last_name_kana = $request->last_name_kana;
        $user->first_name_kana = $request->first_name_kana;
        $user->last_name_kanji = $request->last_name_kanji;
        $user->first_name_kanji = $request->first_name_kanji;
        $user->email = $request->email;

        $user->password = Hash::make($request->password);

        $user->role = User::ROLE_USER;

        $user->save();

        return view('auth.complete');
    }
}

