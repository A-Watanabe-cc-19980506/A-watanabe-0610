<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function addView()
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

    public function list()
    {
        $notifications = Notification::all();
        return view('admin.notification.list', compact('notifications'));
    }

    public function delete($id)
    {
        Notification::find($id)->delete();
        return redirect()->route('admin.notification.list');
    }

    public function detailView($id)
    {
        $notification = Notification::find($id);
        return view('admin.notification.detail', compact('notification'));
    }

    public function update(RegistNotificationRequest $request, $id)
    {
        $notification = Notification::find($id);
        $notification->update($request->all());
        return redirect()->route('admin.notification.list');
    }
}
