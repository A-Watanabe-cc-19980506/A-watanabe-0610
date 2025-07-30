<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
    // お知らせ一覧
    public function index()
    {
        $notifications = Notification::all();
        return view('admin.notification.index', compact('notifications'));
    }

    // お知らせ登録画面
    public function create()
    {
        return view('admin.notification.create');
    }

    // お知らせ登録処理
    public function store(NotificationRequest $request)
    {
        Notification::create($request->validated());

        return redirect()->route('admin.notification.index');
    }

    // お知らせ詳細表示
    public function show(Notification $notification)
    {
        return view('admin.notification.show', compact('notification'));
    }

    // お知らせ更新処理
    public function update(NotificationRequest $request, Notification $notification)
    {
        $notification->update($request->validated());

        return redirect()->route('admin.notification.index');
    }

    // お知らせ削除処理
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notification.index');
    }
}