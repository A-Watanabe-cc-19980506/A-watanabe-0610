<?php

namespace App\Http\Controllers\work;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class ItemController extends Controller
{
    public function index(Request $request){

        if($request->isMethod('get')){
            return view('work.index');
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => '入力された情報に誤りがあります。']);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => '入力された情報に誤りがあります。']);
        }

        Auth::login($user);
        if($user->role == 1){
            return redirect()->route('admin.index');
        } elseif ($user->role == 0){
            return view('work.index');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('work.index');
    }
}
