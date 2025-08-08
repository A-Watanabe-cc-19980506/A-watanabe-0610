<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    // お知らせ一覧
    public function index()
    {
        $today = Carbon::today();

        $notifications = Notification::where('start_at', '<=', $today)
            ->where('end_at', '>=', $today)
            ->orderByDesc('start_at')
            ->get();
        return view('user.notification.list', compact('notifications'));
    }

    // お知らせ詳細
    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('user.notification.detail', compact('notification'));
    }
}
