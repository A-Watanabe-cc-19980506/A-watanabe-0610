<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;


class NotificationController extends Controller
{
    public function add()
    {
        return view('admin.notification.add');

    }

    public function store(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'after_or_equal:start_at'],
        ]);

        // DB保存処理
        Notification::create([
            'title' => $validated['title'],
            'text' => $validated['text'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);
        // 登録後リダイレクト（302）
        return redirect('admin/notification');
    }
    //おしらせリスト
    public function index()
    {
        $notifications = Notification::all();
        return view('admin.notification.table', compact('notifications'));
    }

    //おしらせ詳細表示
    public function show(Notification $notification)
    {
        return view('admin.notification.detail', compact('notification'));
    }

    //おしらせ詳細更新
    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'after_or_equal:start_at'],
        ]);

        $notification->update([
            'title' => $request->title,
            'text' => $request->text,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()->route('admin.notification.index');

    }
    //おしらせ削除
    public function destroy(Notification $notification)
    {
        $notification->delete();

        // 削除後、トップ（商品一覧）へリダイレクト（302）
        return redirect('/admin/notification');
    }



}
