<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\News;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = News::orderBy('id', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(StoreNotificationRequest $request)
    {
        News::create([
            'title' => $request->title,
            'body' => $request->body,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを登録しました');
    }

    public function show($id)
    {
        $notification = News::findOrFail($id);
        return view('admin.notifications.show', compact('notification'));
    }

    public function edit($id)
    {
        $notification = News::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(UpdateNotificationRequest $request, $id)
    {
        $notification = News::findOrFail($id);

        $notification->update([
            'title' => $request->title,
            'body' => $request->body,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを更新しました');
    }

    public function destroy($id)
    {
        $notification = News::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを削除しました');
    }
}
