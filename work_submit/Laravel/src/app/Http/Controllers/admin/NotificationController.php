<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
{
    $notifications = Notification::orderBy('id', 'desc')->get();

    return view('admin.notifications.index', compact('notifications'));
}


    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $this->validateNotification($request);
        Notification::create($request->all());

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを登録しました。');
    }

    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(Request $request, $id)
    {
        $this->validateNotification($request);
        $notification = Notification::findOrFail($id);
        $notification->update($request->all());

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを更新しました。');
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'お知らせを削除しました。');
    }

    private function validateNotification(Request $request)
    {
        return $request->validate([
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ], [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.date' => 'お知らせ終了日は日付形式で入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降で指定してください。',
        ]);
    }
}
