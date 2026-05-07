<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Http\Requests\RegistNotificationRequest;


class NotificationController extends Controller
{

      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
      $notifications = Notification::get();
      return view('admin.notification.notifications', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     *
     *
     *  @return \Illuminate\Http\Response
     */
    public function create()
    {
      return view('admin.notification.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RegistNotificationRequest $request)
    {
      $create = new notification;
      $create -> title = $request -> title;
      $create -> text = $request -> text;
      $create -> start_at = $request -> start_at;
      $create -> end_at = $request -> end_at;

      $create -> save();
      return redirect()->route('admin.notifications.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return redirect()->route('admin.notifications.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $notification = Notification::get()->where('id',$id)->first();
        return view('admin.notification.edit', compact('notification'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RegistNotificationRequest $request, $id)
    {

        $notification = Notification::get()->where('id',$id)->first();
        $notification->title = $request -> title;
        $notification->text = $request -> text;
        $notification->start_at = $request -> start_at;
        $notification->end_at = $request -> end_at;
        $notification->update();
        return redirect()->route('admin.notifications.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $db_data = new Notification;
        $db_data->destroy($id);
        return redirect()->route('admin.notifications.index');
    }
}
