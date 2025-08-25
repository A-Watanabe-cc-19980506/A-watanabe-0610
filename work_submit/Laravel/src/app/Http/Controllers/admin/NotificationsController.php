<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\NotificationRequest;

class NotificationsController extends Controller
{
    // 一覧
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    // 作成画面
    public function create()
    {
        return view('admin.notifications.create');
    }

    // 保存
    public function store(NotificationRequest $request)
    {
        Notification::create($request->validated());
        return redirect()->route('admin.notifications.index');
    }

    // 編集画面
    public function edit(Notification $notification)
    {
        return view('admin.notifications.edit', compact('notification'));
    }

    // 更新
    public function update(NotificationRequest $request, Notification $notification)
    {
        $notification->update($request->validated());
        return redirect()->route('admin.notifications.index');
    }

    // 削除
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index');
    }
}
