<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
	//
	public function signin()
	{
		return view('login.signin');
	}

	public function verify(Request $request)
	{

		$userInfo = [
			'email' => $request->input('mail'),
			'password' => $request->input('password'),
		];

		if (Auth::attempt($userInfo)) {
			$request->session()->regenerate();

			$user = Auth::user();

			if($user->role === 1){
				return redirect()->route('admin.index');
			} else{
				return redirect()->route('top');
			}
		}

		return back()->withErrors(['mail' => 'メールアドレスまたはパスワードが正しくありません。'])->withInput();
	}

	public function signout(Request $request)
	{
		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();
		return redirect()->route('top');
	}
}
