<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use Illuminate\Support\Carbon;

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
    public function notice()
    {
        $now = Carbon::now();
        $now->toDateString(); 

        $notice = Notice::where('start', '>=', $now)
                        ->where('end', '>=', $now)
                        ->get();

        return view('notice',compact('notice'));
    }
    public function detail($id)
    {
        $notice = Notice::find($id);
        return view('notice-detail',compact('notice'));   
    }
    public function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard'); 
        }
        return redirect()->route('user.dashboard'); 
    }

}
