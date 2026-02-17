<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
  public function showLogin() {        
    return view('auth.login');
  }

  public function login(LoginRequest $request) {
    $credentials = $request->validated();
    if (Auth::attempt($credentials)) {
      $request -> session() -> regenerate();
      $user = Auth::user(); 
      if ($user->role === User::ROLE_ADMIN) {
        return redirect() -> route('admin.index');
      }
      return redirect() -> route('user');
    }

    return back()->withErrors([
      'password' => '入力された情報に誤りがあります。',
    ])->withInput();
  }

  public function logout(Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();
        
    return redirect () -> route('user');
  }
}