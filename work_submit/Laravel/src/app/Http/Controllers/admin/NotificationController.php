<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use Carbon\Carbon;

class NotificationController extends Controller
{
    // お知らせ一覧画面
    public function top()
    {
        $notifications = Notification::all();

        if($notifications->isEmpty()){
            $notifications = [];
        }

        return view('admin/notification/top',  compact('notifications'));
    }

    // お知らせ登録処理
    public function add(RegistNotificationRequest $request)
    {
        Notification::create([
            'title' => $request['title'],
            'text' => $request['text'],
            'start_at' => $request['start_at'],
            'end_at' => $request['end_at']
        ]);

        return redirect()->route('admin.notification.top');
    }

    // お知らせ削除処理
    public function delete($id)
    {
        $delete = Notification::find($id);
        $delete->delete();

        return redirect()->route('admin.notification.top');
    }

    // お知らせ詳細画面
    public function detail($id)
    {
        $detail = notification::find($id);
        $start_at = Carbon::parse($detail->start_at)->toDateString();
        $end_at = Carbon::parse($detail->end_at)->toDateString();

        return view('admin/notification/detail', compact('detail', 'start_at', 'end_at'));
    }

    // お知らせ更新処理
    public function update(UpdateNotificationRequest $request, $id)
    {
        $update = notification::find($id);

        $update->fill([
            'title' => $request->title,
            'text' => $request->text,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);
        $update->save();

        return redirect()->route('admin.notification.top');
    }
}
