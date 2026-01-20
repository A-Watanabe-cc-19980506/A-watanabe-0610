<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Carbon\Carbon;

class UserNotificationController extends Controller
{
public function index()
{
    $now = now();

    $notifications = Notification::where('start_at', '<=', $now)
        ->where('end_at', '>=', $now)
        ->orderBy('start_at', 'desc')
        ->get();

    return view('user.notifications_index', compact('notifications'));
}



public function show($id)
{
    $notification = Notification::findOrFail($id);
    return view('user.notifications_show', compact('notification'));
}

}

