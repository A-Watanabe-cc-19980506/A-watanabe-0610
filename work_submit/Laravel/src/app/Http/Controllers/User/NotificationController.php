<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('user.notification_list', compact('notifications'));
    }

    public function show($id)
    {
    $notification = Notification::findOrFail($id);
    return view('user.notification_detail', compact('notification'));
    }
}
