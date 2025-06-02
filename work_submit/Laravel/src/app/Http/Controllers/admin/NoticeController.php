<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistNoticeRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Notice;
use Illuminate\Support\Facades\Gate;

class NoticeController extends Controller
{
    // お知らせ一覧表示
    public function index()
    {
        $notifications = Notice::all();
        return view('admin.notices.index', compact('notifications'));
    }

    // お知らせ作成フォーム表示
    public function create()
    {
        return view('admin.notices.create');
    }

    // お知らせ保存
    public function store(RegistNoticeRequest $request)
    {
        DB::table('notifications')->insert([
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'start_at' => $request->input('start_at'),
            'end_at' => $request->input('end_at'),
        ]);
        return redirect()->route('admin.notices.index');
    }

    // お知らせ詳細表示
    public function show($id)
    {
        $notification = Notice::find($id);
        return view('admin.notices.show', compact('notification'));
    }

    // お知らせ編集フォーム表示
    public function edit($id)
    {
        $notice = Notice::find($id);
        return view('admin.notices.edit', ['notice' => $notice]);
    }

    // お知らせ更新
    public function update(RegistNoticeRequest $request, $id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update([
                'title' => $request->input('title'), 
                'text' => $request->input('text'), 
                'start_at' => $request->input('start_at'), 
                'end_at' => $request->input('end_at')
            ]);
        return redirect()->route('admin.notices.index');
    }

    // お知らせ削除
    public function destroy($id)
    {
        $notice = Notice::find($id);
        $notice->delete();
        return redirect()->route('admin.notices.index');
    }
}
