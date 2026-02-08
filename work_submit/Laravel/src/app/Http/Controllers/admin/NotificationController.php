<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;
use Illuminate\Http\Request;


class NotificationController extends Controller
{
    public function add()
    {
        return view('admin.notification.add');

    }
    public function store(NotificationRequest $request)
    {
        // DB保存処理
        Notification::create($request->validated());
        // 登録後リダイレクト（302）
        return redirect()->route('admin.notification.index');
    }
    //おしらせリスト
    public function index()
    {
        $notifications = Notification::all();
        return view('admin.notification.table', compact('notifications'));
    }
    //おしらせ詳細表示
    public function show(Notification $notification)
    {
        return view('admin.notification.detail', compact('notification'));
    }
    //おしらせ詳細更新
    public function update(NotificationRequest $request, Notification $notification)
    {
        $notification->update($request->validated());
        return redirect()->route('admin.notification.index');
    }
    //おしらせ削除
    public function destroy(Notification $notification)
    {
        $notification->delete();
        // 削除後、トップ（おしらせ一覧）へリダイレクト（302）
        return redirect()->route('admin.notification.index');
    }
}
