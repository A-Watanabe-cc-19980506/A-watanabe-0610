<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
   public function index()
    {
        $today = Carbon::today();

        // 開始日 <= 今日 <= 終了日 のお知らせだけ取得
        $notifications = Notification::where('start_at', '<=', $today)
            ->where('end_at', '>=', $today)
            ->orderBy('start_at', 'desc')
            ->get();

        return view('user.Notification.index', compact('notifications'));
    }

    // 詳細
    public function show($id)
    {
        $notification = Notification::findOrFail($id);

        return view('user.notification.show', compact('notification'));
    }
}
