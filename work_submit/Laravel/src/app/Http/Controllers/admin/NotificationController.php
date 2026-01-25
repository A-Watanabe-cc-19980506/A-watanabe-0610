<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;


class NotificationController extends Controller
{
    //お知らせ一覧
    public function index()
    {
        $notices = Notice::all();
        return view('admin.notifications.index', compact('notices'));
    }

    // お知らせ登録画面
    public function create()
    {
        return view('admin.notifications.create');
    }

    // お知らせ登録処理
    public function store(Request $request)
    {
        $rules = [
        'title'       => 'required|max:255',
        'body'        => 'required|max:255',
        'start_date'  => 'required|date',
        'end_date'    => 'required|date|after_or_equal:start_date',
        ];

        $messages = [
        // required
        'title.required'      => 'タイトルは必ず入力してください。',
        'body.required'       => 'お知らせ内容は必ず入力してください。',
        'start_date.required' => 'お知らせ開始日は必ず入力してください。',
        'end_date.required'   => 'お知らせ終了日は必ず入力してください。',

        // max
        'title.max' => 'タイトルは255文字以内で入力してください。',
        'body.max'  => 'お知らせ内容は255文字以内で入力してください。',

        // date
        'start_date.date' => 'お知らせ開始日は日付形式で入力してください。',
        'end_date.date'   => 'お知らせ終了日は日付形式で入力してください。',

        // after_or_equal
        'end_date.after_or_equal'
            => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ];

        // バリデーション（入力チェック）
        $validated = $request->validate($rules, $messages);
        // お知らせを DBに登録
        Notice::create($validated);
        // 一覧画面に行く処理
        return redirect()->route('admin.notifications.index');
    }

    // 編集画面
    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.notifications.edit', compact('notice'));
    }

    // 更新処理
    public function update(Request $request, $id)
    {
        $rules = [
            'title'       => 'required|max:255',
            'body'        => 'required|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
        ];

        $messages = [
            'title.required' => 'タイトルは必ず入力してください。',
            'body.required'  => 'お知らせ内容は必ず入力してください。',
            'title.max'      => 'タイトルは255文字以内で入力してください。',
            'body.max'       => 'お知らせ内容は255文字以内で入力してください。',
            'start_date.date'=> 'お知らせ開始日は日付形式で入力してください。',
            'end_date.date'  => 'お知らせ終了日は日付形式で入力してください。',
            'end_date.after_or_equal'
                => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
        ];

        $validated = $request->validate($rules, $messages);

        $notice = Notice::findOrFail($id);
        $notice->update($validated);

        return redirect()->route('admin.notifications.index');

    }

    // 削除処理
    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        $notice->delete();

        return redirect()->route('admin.notifications.index');
    }
}

