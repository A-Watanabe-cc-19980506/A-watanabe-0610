<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\RegistNotificationRequest;
use Illuminate\Support\Facades\DB;


class NotificationController extends Controller
{
  //お知らせ登録画面表示
  public function add(){
    return view('admin.notification.add');
  }
  //お知らせ登録処理
  public function notificationAdd(RegistNotificationRequest $request){
    //登録処理
      Notification::create([
        'title'        => $request['title'],
        'text'         => $request['text'],
        'start_at'     => $request['start_at'],
        'end_at'       => $request['end_at']
      ]);
    return redirect()->route('admin.notification.list');
  }
  //お知らせ一覧画面表示
  public function notification(){
    $notifications = Notification::all();
    return view('admin.notification.list', compact('notifications'));
  }
   //お知らせ削除
   public function delete($id){
    $notification = Notification::find($id);
    $notification->delete();
    return redirect()->route('admin.notification.list');
  }
  //お知らせ詳細表示
  public function detail($id){
    $notification = Notification::find($id);
    return view('admin.notification.detail', compact('notification'));
  }
  //お知らせ更新処理
  public function update(RegistNotificationRequest $request, $id){
    $notification = Notification::find($id);
    $notification->update($request->all());
    return redirect()->route('admin.notification.list');
  }
}
