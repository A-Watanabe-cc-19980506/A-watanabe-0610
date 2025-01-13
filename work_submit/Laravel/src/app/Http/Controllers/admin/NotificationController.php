<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Requests\NotificationRequest;

class NotificationController extends Controller
{
    // お知らせ登録画面を表示する
    public function add(){
        return view('admin.notification.add');
    }

    // お知らせ保存処理
    public function store(NotificationRequest $request) {
        $validatedData = $request->validated();

        Notification::create([
            'title' => $validatedData['title'],
            'text' => $validatedData['text'],
            'start_at' => $validatedData['start_at'],
            'end_at' => $validatedData['end_at']
        ]);

        return redirect()->route('admin.notification.list');
    }

    // お知らせ一覧を表示する
    public function list() {
        $notifications = Notification::all();
        return view('admin.notification.list')->with(compact('notifications'));
    }

    // お知らせ削除処理
    public function delete(string $notificationId) {
        $notification = Notification::findOrFail($notificationId);
        $notification->delete();
        return redirect()->route('admin.notification.list'); 
    }

    // お知らせ詳細を表示する
    public function show(string $notificationId)  {
        $notification = Notification::findOrFail($notificationId);
        return view('admin.notification.show', compact('notification'));
    }

    // お知らせ更新処理
    public function update(string $notificationId, NotificationRequest $request) {
        $validatedData = $request->validated();
        $notification = Notification::findOrFail($notificationId);

        $notification->update([
            'title' => $validatedData['title'],
            'text' => $validatedData['text'],
            'start_at' => $validatedData['start_at'],
            'end_at' => $validatedData['end_at']
        ]);

        return redirect()->route('admin.notification.list');
    }

    // お知らせ一覧（有効日時）を表示する
    public function listActive() {
        $currentDateTime = now()->toDateString();

        $notifications = Notification::where('start_at', '<=', $currentDateTime)
                                        ->whereRaw('DATE(end_at) >= ?', [$currentDateTime])
                                        ->get();

        return view('notification.list', compact('notifications'));
    }

    // お知らせ詳細（有効日時）を表示する
    public function showActive(string $notificationId) {
        $currentDateTime = now();
        
        $notification = Notification::where('id', $notificationId)
                                        ->where('start_at', '<=', $currentDateTime)
                                        ->where('end_at', '>=', $currentDateTime)
                                        ->firstOrFail();

        return view('notification.show', compact('notification'));
    }
}
