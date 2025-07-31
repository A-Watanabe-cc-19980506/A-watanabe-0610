<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNoticeRequest;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
// 登録画面
  public function add()
  {
    return view('admin.notice.add');
  }

  // 登録処理
  public function register(RegistNoticeRequest $request)
  {

    $Notifications = new Notification();
    $Notifications->title = $request->title;
    $Notifications->text = $request->text;
    $Notifications->start_at = $request->start_at;
    $Notifications->end_at = $request->end_at;
    $Notifications->save();

    return redirect()->route('admin.notice.list');
  }

  // お知らせ一覧
  public function list(Request $request)
  {
    $notifications = Notification::all();
    return view('admin.notice.list', compact('notifications'));
  }

  // 削除処理
    public function destroy($id)
  {
    $notifications =Notification ::find($id);
        // レコードを削除
        $notifications->delete();
    return redirect()->route('admin.notice.list');
  }

  // 更新画面
  public function details($id)
    {
      $notifications =  Notification::find($id); 
      return view('admin.notice.details', compact('notifications'));
    }

  // 更新処理
  public function update(RegistNoticeRequest $request, $id)
    {
        $notifications =Notification ::find($id);
        $updatenotification = $notifications->updatenotifications($request, $notifications);
        return redirect()->route('admin.notice.list');
    }
}