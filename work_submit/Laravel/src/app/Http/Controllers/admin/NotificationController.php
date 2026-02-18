<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\NotificationsRequest;


class NotificationController extends Controller
{
  // お知らせ一覧
  public function index()
  {
    $notifications = Notification::all();
    return view('admin.notification.index', compact('notifications'));
  }
  // お知らせ画面登録
  public function create()
  {
    return view('admin.notification.create');
  }

  // お知らせ登録処理
  public function store(NotificationsRequest $request)
  {
    // DBに保存
    Notification::create([
      'title' => $request->title,
      'text' => $request->text,
      'start_at' => $request->start_at,
      'end_at' => $request->end_at,
    ]);

    // 一覧へ
    return redirect()->route('admin.notifications.index');
  }

  // 削除
  public function destroy($id)
  {
    $notification = Notification::findOrFail($id);  // 取得
    $notification->delete();  //削除

    return redirect()->route('admin.notifications.index');
  }

  // お知らせ詳細
  public function show($id)
  {
    $notification = Notification::find($id);
    
    return view('admin.notification.show',compact('notification'));

  }

  //更新
  public function update(Request $request, Notification $notification)
  {
    $notification->title = $request->title;
    $notification->text = $request->text;
    $notification->start_at = $request->start_at;
    $notification->end_at = $request->end_at;
    $notification->save();

    return redirect()->route('admin.notifications.index');
  }
}
