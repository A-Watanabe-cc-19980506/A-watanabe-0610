<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // 一覧表示
    public function index()
    {
        $notifications = Notification::all();
        return view('admin.product.list', compact('products'));
    }

    // 新規作成画面
    public function create()
    {
        return view('admin.notification.create');
    }

    // 新規登録処理
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ]);

        Notification::create($request->all());

        return redirect()->route('admin.notification.index')->with('success', '通知を追加しました');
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
    public function update(Request $request, Notification $notification)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ]);

        $notification->update($request->only('title', 'text', 'start_at', 'end_at'));

        return redirect()->route('admin.news.list')->with('success', '更新しました');
    }

    // 削除処理
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()->route('admin.notification.index')->with('success', '通知を削除しました');
    }
}
