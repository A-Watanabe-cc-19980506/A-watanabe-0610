<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Models\Notification;

class NotificationController extends Controller
{
        return [
    // お知らせ一覧画面表示
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notification.index', compact('notifications'));
    }

    // お知らせ登録画面表示
    public function create()
    {
        return view('admin.notification.create');
    }

    // 登録処理
    public function store(RegistNotificationRequest $request)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // 登録
        Notification::create($validated);

        return redirect()->route('admin.notifications.index');
    }

    // お知らせ詳細画面表示
    public function show(Notification $notification)
    {
        return view('admin.notification.show', compact('notification'));
    }

    // 更新処理
    public function update(RegistNotificationRequest $request, Notification $notification)
    {
        // バリデーション済みのデータを取得
        $validated = $request->validated();

        // 更新処理
        $notification->update($validated);

        return redirect()->route('admin.notifications.index');
    }

    // 削除処理
    public function destroy(Notification $notification)
    {
        // 論理削除
        $notification->delete();

        return redirect()->route('admin.notifications.index');
    }
}
