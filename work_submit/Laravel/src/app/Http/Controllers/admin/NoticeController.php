<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNoticeRequest;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
// 登録画面
  public function create()
  {
    return view('admin.notice.create');
  }

  // 登録処理
  public function store(RegistNoticeRequest $request)
  {

    $Notifications = new Notification();
    $Notifications->title = $request->title;
    $Notifications->text = $request->text;
    $Notifications->start_at = $request->start_at;
    $Notifications->end_at = $request->end_at;
    $Notifications->save();

    return redirect()->route('admin.notice.index');
  }

  // お知らせ一覧
  public function index(Request $request)
  {
    $notifications = Notification::all();
    return view('admin.notice.index', compact('notifications'));
  }

  // 削除処理
    public function destroy($id)
  {
    $notifications =Notification ::find($id);
        // レコードを削除
        $notifications->delete();
    return redirect()->route('admin.notice.index');
  }

  // 更新画面
  public function edit($id)
    {
      $notifications =  Notification::find($id); 
      return view('admin.notice.edit', compact('notifications'));
    }

  // 更新処理
  public function update(RegistNoticeRequest $request, $id)
    {
        $notifications =Notification ::find($id);
        $updatenotification = $notifications->updatenotifications($request, $notifications);
        return redirect()->route('admin.notice.index');
    }
}