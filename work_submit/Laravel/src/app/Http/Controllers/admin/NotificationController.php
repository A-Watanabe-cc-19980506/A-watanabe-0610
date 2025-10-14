<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // お知らせタイトルの省略文字数
    const NOTIFICATION_TITLE_LIMIT = 20;

    // バリデーションルール
    private function getValidationRules()
    {
        return [
            'title'    => 'required|string|max:255',
            'text'     => 'required|string|max:255',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after_or_equal:start_at',
        ];
    }
    // バリデーションメッセージ
    private function getValidationMessages()
    {
        return [
            'title.required'  => 'タイトルは必ず入力してください。',
            'title.max'  => 'タイトルは255文字以内で入力してください。',

            'text.required'  => 'お知らせ内容は必ず入力してください。',
            'text.max'       => 'お知らせ内容は255文字以内で入力してください。',

            'start_at.required' => 'お知らせ開始日は必ず入力してください。',
            'start_at.date' => 'お知らせ開始日は日付形式で入力してください。',

            'end_at.required' => 'お知らせ終了日は必ず入力してください。',
            'end_at.date'    => 'お知らせ終了日は日付形式で入力してください。',
            'end_at.after_or_equal'    => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ];
    }

    // お知らせ一覧画面表示
    public function index()
    {
        $notifications = Notification::orderBy('start_at', 'desc')->get();
        return view('admin.notification.index', [
            'notifications' => $notifications,
            'notificationTitleLimit' => self::NOTIFICATION_TITLE_LIMIT,
        ]);
    }

    // お知らせ登録画面表示
    public function create()
    {
        return view('admin.notification.create');
    }

    // 登録処理
    public function store(Request $request)
    {
        // バリデーション共通メソッドを呼び出す
        $validated = $request->validate(
            $this->getValidationRules(),
            $this->getValidationMessages()
        );

        // 登録
        Notification::create($validated);

        return redirect()->route('admin.notifications.index');
    }

    // お知らせ詳細画面表示
    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.notification.show', compact('notification'));
    }

    // 更新処理
    public function update(Request $request, Notification $notification)
    {
        // バリデーション共通メソッドを呼び出す
        $validated = $request->validate(
            $this->getValidationRules(),
            $this->getValidationMessages()
        );

        // 更新処理
        $notification->update($validated);

        // リダイレクト
        return redirect()->route('admin.notifications.index');
    }

    // 削除処理
    public function destroy(Notification $notification)
    {
        // 論理削除
        $notification->delete();

        return redirect()->route('admin.notifications.index');
    }
}
