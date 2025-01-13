<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Requests\NotificationRequest;

class NotificationController extends Controller
{
    public function add(){
        return view('admin.notification.add');
    }

    public function store(NotificationRequest $request) {
        $validatedData = $request->validated();

        Notification::create([
            'title' => $validatedData['title'],
            'text' => $validatedData['text'],
            'start_at' => $validatedData['start_at'],
            'end_at' => $validatedData['end_at']
        ]);

        return redirect()->route('admin.notification.list');
    }

    public function list() {
        $notifications = Notification::all();
        return view('admin.notification.list')->with(compact('notifications'));
    }

    public function delete(string $notificationId) {
        $notification = Notification::findOrFail($notificationId);
        $notification->delete();
        return redirect()->route('admin.notification.list'); 
    }

    public function show(string $notificationId)  {
        $notification = Notification::findOrFail($notificationId);
        return view('admin.notification.show', compact('notification'));
    }

    public function update(string $notificationId, NotificationRequest $request) {
        $validatedData = $request->validated();
        $notification = Notification::findOrFail($notificationId);

        $notification->update([
            'title' => $validatedData['title'],
            'text' => $validatedData['text'],
            'start_at' => $validatedData['start_at'],
            'end_at' => $validatedData['end_at']
        ]);

        return redirect()->route('admin.notification.list');
    }

    public function listActive() {
        $currentDateTime = now()->toDateString();

        $notifications = Notification::where('start_at', '<=', $currentDateTime)
                                        ->whereRaw('DATE(end_at) >= ?', [$currentDateTime])
                                        ->get();

        return view('notification.list', compact('notifications'));
    }

    public function showActive(string $notificationId) {
        $notification = Notification::findOrFail($notificationId);

        return view('notification.show', compact('notification'));
    }
}
