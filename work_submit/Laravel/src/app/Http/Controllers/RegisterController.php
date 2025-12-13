<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'last_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'first_name_kana' => ['required', 'max:30', 'regex:/^[ァ-ヶー]+$/u'],
            'last_name' => ['required', 'max:30'],
            'first_name' => ['required', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:7', 'max:50'],
        ]);

        return view('auth.register_confirm', ['data' => $validated]);
    }

    public function complete(Request $request)
    {
        User::create([
            'last_name_kana' => $request->last_name_kana,
            'first_name_kana' => $request->first_name_kana,
            'last_name' => $request->last_name,
            'first_name' => $request->first_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 0,
        ]);

        return view('auth.register_complete');
    }


    public function back(Request $request)
    {
        return redirect()
            ->route('register')
            ->withInput($request->except('password'));
    }
}

