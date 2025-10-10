<?php

namespace App\Http\Controllers\UserArea;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Carbon\Carbon;

class UserNotificationController extends Controller
{
    // 一覧表示
    public function index()
    {
        $today = Carbon::today();

        $notifications = Notification::where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->orderBy('start_date', 'desc')
            ->get();

        return view('user.notification.index', compact('notifications'));
    }



    // 詳細表示
    public function show(Notification $notification)
    {
        return view('user.notification.show', compact('notification'));
    }
}

