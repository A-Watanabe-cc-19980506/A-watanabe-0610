<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = News::orderBy('id', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => 'required|max:255',
                'body' => 'required|max:255',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ],
            [
                'title.required' => 'タイトルは必ず入力してください。',
                'title.max' => 'タイトルは255文字以内で入力してください。',
                'body.required' => 'お知らせ内容は必ず入力してください。',
                'body.max' => 'お知らせ内容は255文字以内で入力してください。',
                'start_date.required' => 'お知らせ開始日は必ず入力してください。',
                'start_date.date' => 'お知らせ開始日は日付を入力してください。',
                'end_date.required' => 'お知らせ終了日は必ず入力してください。',
                'end_date.date' => 'お知らせ終了日は日付を入力してください。',
                'end_date.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
            ]
        );

        News::create([
            'title' => $request->title,
            'body' => $request->body,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを登録しました');
    }

    public function show($id)
    {
        $notification = News::findOrFail($id);
        return view('admin.notifications.show', compact('notification'));
    }

    public function edit($id)
    {
        $notification = News::findOrFail($id);
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'title' => 'required|max:255',
                'body' => 'required|max:255',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ],
            [
                'title.required' => 'タイトルは必ず入力してください。',
                'title.max' => 'タイトルは255文字以内で入力してください。',
                'body.required' => 'お知らせ内容は必ず入力してください。',
                'body.max' => 'お知らせ内容は255文字以内で入力してください。',
                'start_date.required' => 'お知らせ開始日は必ず入力してください。',
                'start_date.date' => 'お知らせ開始日は日付を入力してください。',
                'end_date.required' => 'お知らせ終了日は必ず入力してください。',
                'end_date.date' => 'お知らせ終了日は日付を入力してください。',
                'end_date.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
            ]
        );

        $notification = News::findOrFail($id);

        $notification->update([
            'title' => $request->title,
            'body' => $request->body,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを更新しました');
    }

    public function destroy($id)
    {
        $notification = News::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', 'お知らせを削除しました');
    }
}
