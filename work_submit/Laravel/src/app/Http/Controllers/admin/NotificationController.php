<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;
use App\Models\Product;

class NotificationController extends Controller
{
    // 登録画面表示
    public function create()
    {
        return view('admin.notifications.create');
    }

    // 登録処理
    public function store(NotificationRequest $request)
    {
        Notification::create([
            'title' => $request->title,
            'content' => $request->content,
            'start_day' => $request->start_day,
            'end_day' => $request->end_day,
        ]);

        return redirect()->route('admin.notifications.index');
    }

    // 一覧
    public function index()
    {
        $notifications = Notification::orderBy('id', 'desc')->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    //表示する
    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        
        return view('admin.notifications.detail', compact('notification'));
    }

    //削除
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        
        $notification->delete();
        
        return redirect()->route('admin.notifications.index');
    }

    //更新
    public function update(NotificationRequest $request, $id)
    {
        $notification = Notification::findOrFail($id);

        $notification->update([
            'title' => $request->title,
            'content' => $request->content,
            'start_day' => $request->start_day,
            'end_day' => $request->end_day,
            ]);
            return redirect()->route('admin.notifications.index');
    }

}
