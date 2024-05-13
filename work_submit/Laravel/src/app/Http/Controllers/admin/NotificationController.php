<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNotificationRequest;

class NotificationController extends Controller
{

  // お知らせ登録画面を表示
  public function add()
  {
    return view('admin.notification.add');
  }

  // お知らせを登録する
  public function register(RegistNotificationRequest $request)
  {
      $notification = new Notification();
      $notification->title = $request->title;
      $notification->text = $request->text;
      $notification->start_at = $request->start_at;
      $notification->end_at = $request->end_at;
      $notification->save();
      return redirect()->route('admin.notification.list');
  }

  // お知らせ一覧画面を表示
  public function list()
  {
    $notifications = Notification::orderBy('start_at','desc')->get();
    return view('admin.notification.list',['notifications' => $notifications]);
  }

  // お知らせを更新する
  public function update(RegistNotificationRequest $request)
  {
      $notification = Notification::find($request->id);
      if ($notification) {
          $notification->update([
            "title" => $request->title,
            "text" => $request->text,
            "start_at" => $request->start_at,
            "end_at" => $request->end_at,
          ]);
      }
      return redirect()->route('admin.notification.list');
  }

  // お知らせ詳細画面を表示
  public function showDetail($id)
  {
      $notification = Notification::find($id);
      if(is_null(($notification))){
        return redirect(route('admin.notification.list'));
      }
      return view('admin/notification/detail', ['notification' => $notification]);
  }

  // お知らせを削除する
  public function delete($id)
  {
    Notification::destroy($id);
    return redirect(route('admin.notification.list'));
  }
}
