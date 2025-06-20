<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the notifications.
     *
     * @return \Illuminate\View\View
     */
    // 一覧表示
    public function index()
    {
        $notifications = Notification::latest()->get();
        return view('admin.notification.index', compact('notifications'));
    }

    // 新規作成画面
    public function create()
    {
        return view('admin.notification.create');
    }

    // 新規登録処理
    public function store(StoreNotificationRequest $request)
    {
        $validated = $request->validated();
        Notification::create($validated);

        return redirect()
            ->route('admin.notification.index')
            ->with('success', 'お知らせを登録しました');
    }

    // 詳細表示
    public function show(Notification $notification)
    {
        return view('admin.notification.show', compact('notification'));
    }

    // 編集画面
    public function edit(Notification $notification)
    {
        return view('admin.notification.edit', compact('notification'));
    }

    // 更新処理
    public function update(UpdateNotificationRequest $request, Notification $notification)
    {
        $validated = $request->validated();
        $notification->update($validated);

        return redirect()
            ->route('admin.notification.index')
            ->with('success', '更新しました。');
    }

    // 削除処理
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()
            ->route('admin.notification.index')
            ->with('success', '削除しました。');
    }
}
