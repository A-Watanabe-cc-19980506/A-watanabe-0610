<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Validation\ValidationException;

class NotificationController extends Controller{
    public function create(){
        return view('admin.notification.create');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|max:255',
            'text' => 'required|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ], [
            'title.required' => 'タイトルは必ず入力してください。',
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'title.max' => 'タイトル内容は255文字以内で入力してください。',
            'text.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
            'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
            'end_at.date' => 'お知らせ終了日は日付形式で入力してください。',
        ]);
        Notification::create($request->all());
        return redirect()->route('admin.notifications.index')->with('success', 'お知らせを登録しました');
    }

    public function index(){
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notification.index', compact('notifications'));
    }

    public function show($id){
        $notification = Notification::findOrFail($id);
        return view('admin.notification.show', compact('notification'));
    }

    public function update(Request $request, $id){
        $notification = Notification::findOrFail($id);
        try {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
        ], [
            'title.required' => 'タイトルは必ず入力してください。',
            'text.required' => 'お知らせ内容は必ず入力してください。',
            'title.max' => 'タイトルは255文字以内で入力してください。',
            'text.max' => 'お知らせ内容は255文字以内で入力してください。',
            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
            'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',
            'end_at.date' => 'お知らせ終了日は日付形式で入力してください。',
        ]);
        $notification->update($validated);
        return redirect()->route('admin.notifications.index')->with('success', '更新しました');
        }
        catch (ValidationException $e){
        return redirect()
            ->route('admin.notification.show', ['id' => $id])
            ->withErrors($e->validator)
            ->withInput();
        }
    }

    public function destroy($id){
        $notification = Notification::findOrFail($id);
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', '削除しました');
    }
}
