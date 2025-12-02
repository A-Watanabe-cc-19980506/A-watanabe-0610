<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'asc')->get();
        return view('admin.notifications.notification', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.registration'); 
    }

    public function store(RegistNotificationRequest $request)
    {
        $data = $request->validated(); 
        Notification::create($data);

        return redirect()->route('admin.notifications.index')->with('success', 'お知らせを登録しました。');
    }

    public function edit(Notification $notification)
    {
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(RegistNotificationRequest $request, Notification $notification)
    {
        $data = $request->validated();
        $notification->update($data);

        return redirect()->route('admin.notifications.index')->with('success', 'お知らせを更新しました。');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', 'お知らせを削除しました。');
    }
}