<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;

class NotificationController extends Controller
{
  // お知らせ登録画面を表示
  public function add()
  {
    return view('admin.notification.add');
  }

  // 新しいお知らせを登録し、一覧画面にリダイレクト
  public function store(RegistNotificationRequest $request)
  {
    $notification = new Notification();
    $notification->title = $request->title;
    $notification->text = $request->text;
    $notification->start_at = $request->start_at;
    $notification->end_at = $request->end_at;
    $notification->save();
    return redirect()->route('admin.notification.list');
  }

  // お知らせ一覧を表示
  public function list()
  {
    $notifications = Notification::orderBy('start_at', 'desc')->get();
    return view('admin.notification.list', compact('notifications'));
  }

  // 指定されたお知らせの詳細を表示
  public function showDetail($id)
  {
    $notification = Notification::find($id);
    if (is_null($notification)) {
      return redirect()->route('admin.notification.list');
    }
    return view('admin.notification.detail', compact('notification'));
  }

  // 指定されたお知らせを更新
  public function update(UpdateNotificationRequest $request)
  {
    $notification = Notification::find($request->id);
    if (is_null($notification)) {
      return redirect()->route('admin.notification.list');
    }

    $notification->update([
      "title" => $request->title,
      "text" => $request->text,
      "start_at" => $request->start_at,
      "end_at" => $request->end_at,
    ]);
    return redirect()->route('admin.notification.list');
  }

  // 指定されたお知らせを削除し、一覧画面にリダイレクト
  public function delete($id)
  {
    if (empty($id)) {
      return redirect()->route('admin.notification.list');
    }
    Notification::destroy($id);
    return redirect()->route('admin.notification.list');
  }
}
