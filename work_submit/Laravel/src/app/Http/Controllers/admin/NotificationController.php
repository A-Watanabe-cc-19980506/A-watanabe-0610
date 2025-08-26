<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification; 
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;

class NotificationController extends Controller
{
  public function create(){
    return view('admin.notification.create');
  }

    public function index(){
        $notifications = Notification::all(); 
        return view('admin.notification.index', compact('notifications')); 
        
}

public function store(StoreNotificationRequest $request)
{

    Notification::create($request->except('_token'));

    return redirect()->route('admin.notification.index')->with('success', 'お知らせを登録しました');
}
public function show(Notification $notification)
    {

        return view('admin.notification.show', compact('notification'));
}
public function update(UpdateNotificationRequest $request)
{

    $notification = Notification::findOrFail($request->id);
    $notification->update($request->all());

    // 更新
    return redirect()->route('admin.notification.index')->with('success', '更新しました');
}
public function destroy(Notification $notification)
{

    $notification->delete();

    // 削除
    return redirect()->route('admin.notification.index');
}

}
