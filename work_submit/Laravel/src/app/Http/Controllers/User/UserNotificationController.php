<?php

namespace App\Http\Controllers\user;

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
                                            ->get();
        return view('user.notification.list', [
            'notifications' => $notifications
        ]);
    }

    public function detail($notificationId)
    {
        $notification = Notification::find($notificationId);
        
        return view('user.notification.detail', [
            'notification' => $notification
        ]);
    }
}
