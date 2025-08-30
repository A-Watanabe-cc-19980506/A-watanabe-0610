<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $notifications = Notification::query()
            ->whereDate('start_at', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('end_at')
                  ->orWhereDate('end_at', '>=', $today);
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
