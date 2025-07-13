<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index() {
        $today = Carbon::today();

        // 'start_date'が今日以前、'end_date'が今日以降
        $notifications = Notification::where('start_at', '<=', $today)
                                     ->where('end_at', '>=', $today)
                                     ->get();

        return view('shop.notification.index', compact('notifications'));
    }
    public function show(Notification $notification) {
        return view('shop.notification.show',compact('notification'));
    }

}
