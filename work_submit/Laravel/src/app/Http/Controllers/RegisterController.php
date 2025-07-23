<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class RegisterController extends Controller
{
    public function register()
    {
        return view('admin.register');
    }

    public function confirm(RegisterRequest $request)
    {
        $validated = $request->validated();
        $request->session()->put('form_data', $validated);
        return view('admin.confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        $data = $request->session()->get('form_data');
        $request->session()->forget('form_data');
        $user = new User();
        $user->last_name_kana = $data['last_name_kana'];
        $user->first_name_kana = $data['first_name_kana'];
        $user->last_name_kanji = $data['last_name_kanji'];
        $user->first_name_kanji = $data['first_name_kanji'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']); 
        $user->role = 0;
        $user->save();
        return view('admin.complete');
    }

    public function back(Request $request)
    {
        return redirect()->route('register')->withInput();
    }
}
