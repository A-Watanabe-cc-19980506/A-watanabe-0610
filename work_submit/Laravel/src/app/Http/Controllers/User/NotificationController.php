<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;class NotificationController extends Controller
{
    public function index()
    {
        $now = now();
        $notifications = Notification::query()
        ->where('start_at', '<=', $now)
        ->where(function ($q) use ($now) {
            $q->whereNull('end_at')
            ->orWhere('end_at', '>=', $now);
            })
            ->orderByDesc('start_at')
            ->get();
        return view('user.notification_list', compact('notifications'));
    }

    public function show($id)
    {
    $notification = Notification::findOrFail($id);
    return view('user.notification_detail', compact('notification'));
    }
}
