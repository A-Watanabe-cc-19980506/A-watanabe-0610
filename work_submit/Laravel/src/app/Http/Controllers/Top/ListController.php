<?php

namespace App\Http\Controllers\Top;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class ListController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('start_at', '<=', now())
            ->where('end_at', '>=', now())
            ->latest()
            ->get();

        return view('notifications.list', compact('notifications'));
    }
    public function show(Notification $notification)
    {
        return view('notifications.detail', compact('notification'));
    }
}
