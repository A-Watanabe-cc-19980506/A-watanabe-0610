<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistNoticeRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Notice;
use Illuminate\Support\Facades\Gate;
class NoticeController extends Controller
{
    public function shownotice()
    {
        return view('admin.notice');
    }
    public function storenotice(RegistNoticeRequest $request)
    {
        DB::table('notifications')->insert([
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'start_at' => $request->input('start_at'),
            'end_at' => $request->input(('end_at')),
        ]);
        return redirect()->route('admin.notice_list');
    }
    public function shownoticelist()
    {
        $notifications = Notice::all();
        return view('admin.notice_list', compact('notifications'));
    }
    public function notice_detail($id)
    {
        $notifications = Notice::find($id);
        return view('admin.notice_detail', ['notifications' => $notifications]);
    }
    public function notice_delete($id)
    {
        $notifications = Notice::find($id);
        $notifications->delete();
        return redirect()->route('admin.notice_list');
    }
    public function notice_update(RegistNoticeRequest $request, $id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update(['title' => $request->input('title'), 'text' => $request->input('text'), 'start_at' => $request->input('start_at'), 'end_at' => $request->input('end_at')]);
        return redirect()->route('admin.notice_list');
    }
}
