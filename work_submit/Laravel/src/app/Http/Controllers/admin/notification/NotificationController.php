<?php

namespace App\Http\Controllers\admin\notification;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\Notification;
use Exception;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    // お知らせ登録画面
    public function add()
    {
        return view('admin.notification.add');
    }

    // お知らせ登録
    public function register(RegistNotificationRequest $registNotificationRequest)
    {
        $validated = $registNotificationRequest->validated();
        try {
            Notification::create([
                'title' => $validated['title'],
                'text' => $validated['text'],
                'start_at' => $validated['start_at'],
                'end_at' => $validated['end_at'],
            ]);
            return redirect()->route('admin.notification.list');
        } catch (Exception $e) {
            // catchに入ったらログにエラー内容出力
            Log::error('An error occurred: ' . $e->getMessage());
            return back();
        }
    }

    // お知らせ登録一覧
    public function list()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notification.list', compact('notifications'));
    }

    // お知らせ内容の詳細
    public function detail($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.notification.detail', compact('notification'));
    }

    // お知らせの削除
    public function destroy($id)
    {
        $notification = Notification::find($id);
        $notification->delete();
        return redirect()->route('admin.notification.list');
    }

    // お知らせ内容の更新
    public function update(UpdateNotificationRequest $request, $id)
    {
        $validated = $request->validated();
        try {
            $notification = Notification::find($id);
            $notification->update($validated);
            return redirect()->route('admin.notification.list');
        } catch (Exception $e) {
            // catchに入ったらログにエラー内容出力
            Log::error('An error occurred: ' . $e->getMessage());
        }
    }
}
