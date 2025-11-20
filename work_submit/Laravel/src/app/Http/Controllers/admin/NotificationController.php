<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::orderBy('id', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(NotificationRequest $request)
    {
        Notification::create($request->validated());

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを登録しました。');
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(NotificationRequest $request, $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update($request->validated());

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを更新しました。');
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを削除しました。');
    }
}
