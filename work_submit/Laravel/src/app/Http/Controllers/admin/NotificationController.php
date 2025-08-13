<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\Admin\StoreNotificationRequest;
use App\Http\Requests\Admin\UpdateNotificationRequest;

class NotificationController extends Controller{
    public function create(){
        return view('admin.notification.create');
    }

    public function store(StoreNotificationRequest $request){
        $validated = $request->validated();
        Notification::create($validated);
        return redirect()->route('admin.notifications.index')->with('success', 'お知らせを登録しました');
    }

    public function index(){
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notification.index', compact('notifications'));
    }

    public function show($id){
        $notification = Notification::findOrFail($id);
        return view('admin.notification.show', compact('notification'));
    }

    public function update(UpdateNotificationRequest $request, $id){
        $notification = Notification::findOrFail($id);
        $notification->update($request->validated());
        return redirect()->route('admin.notifications.index')->with('success', '更新しました');
    }

    public function destroy($id){
        $notification = Notification::findOrFail($id);
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', '削除しました');
    }
}
