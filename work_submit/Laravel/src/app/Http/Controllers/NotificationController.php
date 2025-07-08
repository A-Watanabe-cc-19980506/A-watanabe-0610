<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $now = now();

        $notifications = Notification::where('start_at', '<=', $now)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_at')
                      ->orWhere('end_at', '>=', $now);
            })
            ->orderBy('start_at', 'desc')
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('notifications.show', compact('notification'));
    }
}
