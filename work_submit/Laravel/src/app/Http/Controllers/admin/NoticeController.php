<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function showForm() {
         $notices = Notice::all();
        return view('admin.notice.showForm', compact('notices'));
    }

    public function index() {
        $notices = Notice::all();
        return view('admin.notice.index', compact('notices'));
    }

    public function store(Request $request) {

        $validated = $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'body' => 'required|max:255',
        ]);

        $notice = new Notice();
        $notice->title = $request->input('title');
        $notice->start_date = $request->input('start_date');
        $notice->end_date = $request->input('end_date');
        $notice->body = $request->input('body');
        $notice->save();

        return redirect()->route('admin.notice.index', ['id' => $notice->id]);
    }

    public function detail($id) {
        $notice = Notice::findOrFail($id);
        return view('admin.notice.detail', ['notice' => $notice]);
    }
    public function confirm(Request $request) {
         $data = $request->all();
    return view('admin.notice.confirm', ['data' => $data]);
    }
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'body' => 'required|max:255',
        ]);
        $notice = Notice::findOrFail($id);
        $notice->title = $validated['title'];
        $notice->start_date = $validated['start_date'];
        $notice->end_date = $validated['end_date'];
        $notice->body = $validated['body'];
        $notice->save();
    return redirect()->route('admin.notice.index');
    }
    public function destroy($id)
    {
       $notice = Notice::findOrFail($id);
       $notice->delete();
    return redirect()->route('admin.notice.index');
    }
    
    
}