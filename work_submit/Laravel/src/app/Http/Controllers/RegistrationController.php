<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Http\Requests\RegistrationRequest;
use App\Rules\DupEmailRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class RegistrationController extends Controller
{
    //登録
    public function registration(Request $request)
    {
        $validated = $request->session()->get('validated', []);
        return view('membership.membership-registration', compact('validated'));
    }
    //確認
    public function confirm(RegistrationRequest $request)
    {
        $validated = $request->validated();
        session()->put('validated',$validated);
        return view('membership.membership-confirm', compact('validated'));
    }
  
    //完了
    public function done(Request $request)
    {
        if($request ->has('back')){
          return redirect()->route('registration')->withInput();
        }
        $validated = $request->session()->get('validated');
      
        try {

            User::create([
                'last_name_kana' => $validated['last_name_kana'],
                'first_name_kana' => $validated['first_name_kana'],
                'last_name_kanji' => $validated['last_name_kanji'],
                'first_name_kanji' => $validated['first_name_kanji'],
                'email' => $validated['email'],
                'email_verified_at' => null,
                'password' => Hash::make($validated['password']),
                'remember_token' => null,
                'role' => User::ROLE_USER,
            ]);

            session()->save();
            return view('membership.membership-done');
        } catch (Exception $e) {
          Log::error('An error occurred: ' . $e->getMessage());
          return back()->withErrors('エラーが発生しました。');
        }
    }
  
}