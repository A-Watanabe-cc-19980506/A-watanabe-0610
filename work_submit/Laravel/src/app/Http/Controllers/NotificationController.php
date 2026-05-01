<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $today = today();

        $notifications = Notification::whereDate('start_at', '<=', $today)
            ->whereDate('end_at', '>=', $today)
            ->get();

        return view('notification.index', compact('notifications'));
    }

    public function show(Notification $notification)
    {
        return view('notification.show', compact('notification'));
    }
}
