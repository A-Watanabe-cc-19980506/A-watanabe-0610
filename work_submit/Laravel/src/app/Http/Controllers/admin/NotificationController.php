<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function show()
    {
        $notifications = Notification::all();
        if($notifications->isEmpty()){
            $notifications = [];
            return view('admin/notification/top' ,compact('notifications'));
        }
        foreach ($notifications as $value) {
            $start_at = Carbon::parse($value['start_at'])->format('Y/m/d');
            $end_at = Carbon::parse($value['end_at'])->format('Y/m/d');
        }
        return view('admin/notification/top',  compact('notifications', 'start_at', 'end_at'));
    }

    public function add(RegistNotificationRequest $request)
    {
        Notification::create([
            'title' => $request['title'],
            'text' => $request['text'],
            'start_at' => $request['start_at'],
            'end_at' => $request['end_at']
        ]);

        return redirect()->route('admin.notification.top');
    }

    public function delete($id)
    {
        $delete = Notification::find($id);
        $delete->delete();
        return redirect()->route('admin.notification.top');
    }

    public function detail($id)
    {
        $detail = notification::find($id);
        $start_at = Carbon::parse($detail->start_at)->toDateString();
        $end_at = Carbon::parse($detail->end_at)->toDateString();
        return view('admin/notification/detail', compact('detail', 'start_at', 'end_at'));
    }

    public function update(UpdateNotificationRequest $request, $id)
    {
        $update = notification::find($id);
        $update->fill([
            'title' => $request->title,
            'text' => $request->text,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
        ]);
        $update->save();
        return redirect()->route('admin.notification.top');
    }
}
