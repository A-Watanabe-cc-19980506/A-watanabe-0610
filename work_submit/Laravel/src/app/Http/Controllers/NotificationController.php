<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $notifications = Notification::whereDate('start_at', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('end_at')
                      ->orWhereDate('end_at', '>=', $today);
            })
            ->orderBy('start_at', 'desc')
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Notification::findOrFail($id);

        return view('notifications.show', compact('notification'));
    }
}