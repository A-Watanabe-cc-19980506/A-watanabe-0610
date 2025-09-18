<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Display a listing of the notifications.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // 現在の日付を取得
        $today = Carbon::today();

        $notifications = Notification::where('start_at', '<=', $today)
                                   ->where('end_at', '>=', $today)
                                   ->orderByDesc('created_at')
                                   ->get();

        return view('notification.index', compact('notifications'));
    }


    public function show(Notification $notification)
    {
        
        return view('notification.show', compact('notification'));
    }
}
