<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UsernotificationController extends Controller
{
    public function notification()
    {
        $today = Carbon::today()->format('Y-m-d');

        $notifications = Notification::where('start_at', '<=', $today)->where('end_at', '>=', $today)->get();
       
       
        /*$notifications = Notification::all();
        
        foreach ($notifications as $notification){
        $start = Carbon::parse($notification->start_at);
        $end = Carbon::parse($notification->end_at);
        }
        $today = today();
        $notifications = DB::table('notifications')->whereDate($today, $start, $end)->get();
    */
        return view('user.notification', compact('notifications'));
    }

    public function detail($id)
    {

        $notifications = Notification::find($id);

        return view('user.notification.detail', compact('notifications'));
    }
}
