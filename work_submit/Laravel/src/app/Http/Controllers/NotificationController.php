<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    //おしらせリスト
    public function index()
    {
        $notifications = Notification::all();
        return view('notification.list', compact('notifications'));
    }
    //おしらせ詳細表示
    public function show(Notification $notification)
    {
        return view('notification.detail', compact('notification'));
    }
}
