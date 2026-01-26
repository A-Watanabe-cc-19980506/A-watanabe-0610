<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticeRequest;
use App\Models\Notice;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateNoticeRequest;

class NoticeController extends Controller
{
    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(StoreNoticeRequest $request)
    {
        Notice::create([
            'title'    => $request->title,
            'text'     => $request->text,
            'start_at' => $request->start_at,
            'end_at'   => $request->end_at,
        ]);

        return redirect()->route('admin.notices.index');
    }

    public function index()
    {
        $notices = Notice::all();
        return view('admin.notices.index', compact('notices'));
    }

    public function destroy($id)
    {
        $notices = Notice::findOrFail($id);
        $notices->delete(); // 論理削除
        return redirect()->route('admin.notices.index');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('admin.notices.edit', compact('notice'));
    }

    public function update(UpdateNoticeRequest $request, $id)
    {
        $notice = Notice::findOrFail($id);

        $notice->update([
            'title'  => $request->title,
            'text' => $request->text,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);

        return redirect()->route('admin.notices.index');
    }
}
