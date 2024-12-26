<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function showAdd()
    {
        return view('admin.notification.add');
    }
    

    public function add(NotificationRequest $request)
    {
        $notification = new Notification;
        $notification->title = $request->title;
        $notification->text = $request->text;
        $notification->start_at = $request->start_at;
        $notification->end_at = $request->end_at;
        $notification->save();

        return redirect()->route('admin.showNotificationIndex');
    }


    public function showIndex()
    {
        $notifications = Notification::orderByDesc('start_at')->orderBy('id')->get();

        return view('admin.notification.index', ['notifications' => $notifications]);
    }


    public function destroy($id)
    {
        $notification = Notification::find($id);
        $notification->delete();

        return redirect()->route('admin.showNotificationIndex');
    }


    public function showDetail($id)
    {
        $notification = Notification::find($id);

        return view('admin.notification.detail', ['notification' => $notification]);
    }


    public function update(NotificationRequest $request)
    {
        $notification = Notification::find($request->id);
        $notification->update([
            "title" => $request->title,
            "text" => $request->text,
            "start_at" => $request->start_at,
            "end_at" => $request->end_at
        ]);

        return redirect()->route('admin.showNotificationIndex');
    }
}
