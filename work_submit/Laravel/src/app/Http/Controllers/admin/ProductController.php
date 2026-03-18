<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login.form');
            }

            /** @var User $user */
            $user = auth()->user();

            if (!$user->isAdmin()) {
                return redirect()->route('top');
            }

            return $next($request);
        });
    }

    // 一覧
    public function index()
    {
        $notifications = Notification::all();
        return view('admin.notifications.index', compact('notifications'));
    }

    // 作成フォーム
    public function create()
    {
        return view('admin.notifications.create');
    }

    // 保存
    public function store(RegistNotificationRequest $request)
    {
        Notification::create($request->validated());

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'お知らせを登録しました。');
    }

    // 詳細
    public function show(Notification $notification)
    {
        return view('admin.notifications.show', compact('notification'));
    }

    // 編集フォーム
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    // 更新処理
    public function update(UpdateNotificationRequest $request, $id)
    {
        $notification = Notification::findOrFail($id);

        $notification->update($request->validated());

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'お知らせを更新しました。');
    }

    // 削除
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'お知らせを削除しました。');
    }
}
