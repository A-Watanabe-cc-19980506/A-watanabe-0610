<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // お知らせ一覧
    public function index()
    {
        $notifications = Notification::all();
        return view('user.notification.list', compact('notifications'));
    }

    // お知らせ詳細
    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('user.notification.detail', compact('notification'));
    }
}
