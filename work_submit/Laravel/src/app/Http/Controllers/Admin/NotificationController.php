<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function create(){
        return view('admin.notification.create');
    }

    public function store(RegistNotificationRequest $request){
        $notification = new Notification;
        $notification->title = $request->input('title');
        $notification->text = $request->input('text');
        $notification->start_at = $request->input('start_at');
        $notification->end_at = $request->input('end_at');
        $notification->save();
        return redirect()->route('admin.notification.list');
    }

    public function list(){
        $notifications = Notification::orderBy('start_at','desc')->get();
        return view('admin.notification.list',compact('notifications'));
    }

    public function detail($notificationId){
        $notification = Notification::find($notificationId);
        return view('admin.notification.detail',compact('notification'));
    }

    public function update(RegistNotificationRequest $request,$notificationId){
        $notification = Notification::find($notificationId);
        $notification->title = $request->input('title');
        $notification->text = $request->input('text');
        $notification->start_at = $request->input('start_at');
        $notification->end_at = $request->input('end_at');
        $notification->save();
        return redirect()->route('admin.notification.list');
    }

    public function delete($notificationId){
        $notification = Notification::find($notificationId);
        $notification->delete();
        return redirect()->route('admin.notification.list');
    }
}