<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function notification()
    {
        $today = Carbon::today()->toDateString();
        $isNotification = true;

        $notifications = Notification::where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->orderBy('start_date', 'desc')
            ->get();

        return view('notification_list', compact('notifications', 'isNotification'));
    }

    public function detail(Notification $notification)
    {
        $isNotification = true;

        return view('notification_detail', compact('notification', 'isNotification'));
    }
}
