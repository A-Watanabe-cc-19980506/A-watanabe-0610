<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function create() {
         return view('admin.notifications.create');
    }

    public function index() {
        $notifications = Notification::all();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function store(Request $request) {

        $validated = $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'body' => 'required|max:255',
        ]);

        $notification = new Notification();
        $notification->title = $request->input('title');
        $notification->start_date = $request->input('start_date');
        $notification->end_date = $request->input('end_date');
        $notification->body = $request->input('body');
        $notification->save();

        return redirect()->route('admin.notifications.index', ['id' => $notification->id]);
    }

    public function show($id) {
        $notification = Notification::findOrFail($id);
        return view('admin.notifications.show', ['notification' => $notification]);
    }
    public function confirm(Request $request) {
         $data = $request->all();
    return view('admin.notifications.confirm', ['data' => $data]);
    }
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'body' => 'required|max:255',
        ]);
        $notification = Notification::findOrFail($id);
        $notification->title = $validated['title'];
        $notification->start_date = $validated['start_date'];
        $notification->end_date = $validated['end_date'];
        $notification->body = $validated['body'];
        $notification->save();
    return redirect()->route('admin.notifications.index');
    }

}