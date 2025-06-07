<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NewsController extends Controller
{
    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'text' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
        ]);

        Notification::create([
            'title' => $validated['title'],
            'text' => $validated['text'],
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
        ]);

        return redirect()->route('admin.news.list')->with('success', 'お知らせを登録しました');
    }

    public function index()
    {
        $notifications = Notification::latest()->get();
        return view('admin.news.index', compact('notifications'));
    }

    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        return view('admin.news.show', compact('notification'));
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
        return redirect()->route('admin.news.list')->with('success', 'お知らせを削除しました。');
    }
}
