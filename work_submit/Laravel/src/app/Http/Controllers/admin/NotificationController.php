<?php

namespace App\Http\Controllers\admin;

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

    public function listView()
    {
        $notifications = Notification::all()->toArray();
        return view('admin.notification.list', compact('notifications'));
    }

    public function listDelete($id)
    {
        Notification::find($id)->delete();
        return redirect()->route('admin.notification.list');
    }

    public function detailView($id)
    {
        $notifications = Notification::find($id)->toArray();
        return view('admin.notification.detail', compact('notifications'));
    }

    public function update(RegistNotificationRequest $request, $id)
    {
        $notification = Notification::find($id);
        $notification->update($request->all());
        return redirect()->route('admin.notification.list');
    }
}
