<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->get();
        return view('notification.index', compact('notifications'));
    }

    public function show($id)
    {
       $notification = Notification::findOrFail($id);
        return view('notification.show', compact('notification'));
    }
}