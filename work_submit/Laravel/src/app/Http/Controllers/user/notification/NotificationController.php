<?php

namespace App\Http\Controllers\user\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function listView()
    {
        $today = Carbon::today();
        $notifications = Notification::whereDate('start_at', '<=', $today)
        ->whereDate('end_at', '>=', $today)->get();
        
        return view('user.notification.list', compact('notifications'));
    }

    public function detailView($id)
    {
        $notifications = Notification::find($id);

        return view('user.notification.detail', compact('notifications'));
    }
}
