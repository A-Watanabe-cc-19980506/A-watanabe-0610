<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Requests\NotificationRequest;

class NotificationController extends Controller
{
    public function create() {
         return view('admin.notifications.create');
    }

    public function index() {
        $notifications = Notification::all();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function store(NotificationRequest $request) {

        $notification = new Notification();
        $notification->title = $request->title;
        $notification->start_at = $request->start_at;
        $notification->end_at = $request->end_at;
        $notification->text = $request->text;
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
     
        $notification = new Notification();
        $notification->title = $request->title;
        $notification->start_at = $request->start_at;
        $notification->end_at = $request->end_at;
        $notification->text = $request->text;
        $notification->save();

    return redirect()->route('admin.notifications.index');
    }

}