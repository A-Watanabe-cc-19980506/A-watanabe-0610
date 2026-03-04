<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Carbon;


class NotificationController extends Controller
{
    //おしらせリスト
    public function index()
    {
        // 現在の日本時間（またはアプリ設定時間）を取得
        $now = Carbon::now();
        //掲載開始日が過ぎており、かつ掲載終了日前であるデータを取得
        $notifications = Notification::where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->orderBy('start_at', 'desc')
            ->get();
        return view('notification.list', compact('notifications'));
    }
    //おしらせ詳細表示
    public function show(Notification $notification)
    {
        return view('notification.detail', compact('notification'));
    }
}
