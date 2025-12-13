<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        $now = Carbon::now('Asia/Tokyo')->toDateString();

        $notifications = Notification::where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->orderBy('start_at', 'desc')
            ->get();

        return view('user.notification.index', compact('notifications'));
    }

    public function show(Notification $notification)
    {
        return view('user.notification.show', compact('notification'));
    }
}
