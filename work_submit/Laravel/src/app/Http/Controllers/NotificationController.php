<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $notifications = Notification::where('start_at', '<=', $today)
                                     ->where('end_at', '>=', $today)
                                     ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('notifications.show', compact('notification'));
    }
}
