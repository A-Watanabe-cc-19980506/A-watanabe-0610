<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Notification;

class NotificationController extends Controller
{
    // お知らせ一覧画面表示
    public function index()
    {
        // 現在日時を取得
        $now = now();
        // お知らせを取得
        $notifications = Notification::whereDate('start_at', '<=', $now) // 掲載開始日が「今日」以前のもの
                                       ->whereDate('end_at', '>=', $now) // 掲載終了日が「今日」以降のもの
                                       ->orderBy('start_at', 'desc')     // 掲載開始日が新しい順
                                       ->get();
        return view('user.notification.index', compact('notifications'));
    }


    // お知らせ詳細画面表示
    public function show(Notification $notification)
    {
        return view('user.notification.show', compact('notification'));
    }
}
