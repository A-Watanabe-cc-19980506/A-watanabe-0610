<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function addview()
    {
        return view('admin.notification.add');
    }

    public function add(RegistNotificationRequest $request)
    {
        Notification::create
        ([
            'title' => $request['title'],
            'text' => $request['text'],
            'start_at' => $request['start_at'],
            'end_at' => $request['end_at'],
        ]);
        return redirect()->route('admin.notification.list');
    }
}
