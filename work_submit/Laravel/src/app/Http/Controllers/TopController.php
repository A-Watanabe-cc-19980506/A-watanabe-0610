<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TopController extends Controller
{
    //
    public function top()
    {
        return view('top');
    }
    public function toppost()
    {
        return view('top');
    }
    public function information()
    {
        return view('information');
    }
    public function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard'); 
        }
        return redirect()->route('user.dashboard'); 
    }

}
