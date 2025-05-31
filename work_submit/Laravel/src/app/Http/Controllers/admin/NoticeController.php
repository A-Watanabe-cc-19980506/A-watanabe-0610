<?php

namespace App\Http\Controllers\admin;
use App\Http\Requests\RegistProductRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Notice;
use Illuminate\Support\Facades\Gate;
class NoticeController extends Controller
{
    public function add(RegistProductRequest $request)
    {
        if (Gate::denies('access-admin')) {
            return redirect('top');
        }
        return view('admin.notice_add');
    }
    public function add_table(RegistProductRequest $request)
    {
        DB::table('notifications')->insert([
            'title' => $request->input('title'),
            'text' => $request->input('text'),
            'start_at' => $request->input('start_at'),
            'end_at' => $request->input(('end_at')),
        ]);
        return redirect()->route('admin.notice_list');
    }
    public function list()
    {
        if (Gate::denies('access-admin')) {
            return redirect('top');
        }
        $notifications = Notice::all();
        return view('admin.notice_list', compact('notifications'));
    }
    public function detail($id)
    {
        if (Gate::denies('access-admin')) {
            return redirect('top');
        }
        $notifications = Notice::find($id);
        return view('admin.notice_detail', ['notifications' => $notifications]);
    }
    public function delete($id)
    {
        $notifications = Notice::find($id);
        $notifications->delete();
        return redirect()->route('admin.notice_list');
    }
    public function update(RegistProductRequest $request, $id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update(['title' => $request->input('title'), 'text' => $request->input('text'), 'start_at' => $request->input('start_at'), 'end_at' => $request->input('end_at')]);
        return redirect()->route('admin.notice_list');
    }
}
