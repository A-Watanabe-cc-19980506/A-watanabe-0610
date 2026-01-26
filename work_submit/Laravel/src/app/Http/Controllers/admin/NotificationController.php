<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;
use App\Http\Requests\StoreNotificationRequest;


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
    public function store(StoreNotificationRequest $request)
    {
        // お知らせを DBに登録
        Notice::create($request->validated());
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
    public function update(StoreNotificationRequest $request, $id)
    {
        $notice = Notice::findOrFail($id);
        $notice->update($request->validated());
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

