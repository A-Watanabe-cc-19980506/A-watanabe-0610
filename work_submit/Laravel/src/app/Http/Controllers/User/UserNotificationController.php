<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class UserNotificationController extends Controller
{
    public function list()
    {
        $notifications = Notification::where('start_at', '<=', Carbon::today())
                                        ->where('end_at', '>=', Carbon::today())
                                        ->orderBy('start_at', 'desc')
                                        ->get();
        return view('user.notification.list', compact('notifications'));
    }

    public function detail($notificationId)
    {
        $notification = Notification::find($notificationId);
        
        return view('user.notification.detail', compact('notification'));
    }
}
