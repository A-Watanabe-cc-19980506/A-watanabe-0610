<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    //お知らせ一覧
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    //お知らせ登録画面
    public function create()
    {
        return view('admin.notifications.create');
    }

    //お知らせ登録処理
    public function store(Request $request)
{
    $request->validate(
        [
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ],
        [
            'title.required' => 'タイトルは必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'text.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ],
        [
            'start_at' => 'お知らせ開始日',
            'end_at'   => 'お知らせ終了日',
        ]
    );

    Notification::create([
        'title'    => $request->title,
        'text'     => $request->text,
        'start_at' => $request->start_at,
        'end_at'   => $request->end_at,
    ]);

    return redirect()
        ->route('admin.notifications.index')
        ->with('success', 'お知らせを登録しました');
}

    //お知らせ削除
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'お知らせを削除しました');
    }

    public function show(Notification $notification)
    {
    return view('admin.notifications.show', compact('notification'));
    }
    
    public function update(Request $request, Notification $notification)
    {

    $request->validate([
        'title'    => 'required|string|max:255',
        'text'     => 'required|string|max:255',
        'start_at' => 'required|date',
        'end_at'   => 'required|date|after_or_equal:start_at',
    ],
    [
        'title.required' => 'タイトルは必ず入力してください。',
        'title.max' => 'タイトルは255文字以内で入力してください。',
        'text.required' => 'お知らせ内容は必ず入力してください。',
        'text.max' => 'お知らせ内容は255文字以内で入力してください。',
        'start_at.required' => 'お知らせ開始日は必ず入力してください。',
        'end_at.required' => 'お知らせ終了日は必ず入力してください。',
        'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    ],
    [
        'start_at' => 'お知らせ開始日',
        'end_at'   => 'お知らせ終了日',
    ]
    );

    $notification->update([
        'title'    => $request->title,
        'text'     => $request->text,
        'start_at' => $request->start_at,
        'end_at'   => $request->end_at,
    ]);

    return redirect()
    ->route('admin.notifications.index')
    ->with('success', 'お知らせを更新しました');
    }
}

