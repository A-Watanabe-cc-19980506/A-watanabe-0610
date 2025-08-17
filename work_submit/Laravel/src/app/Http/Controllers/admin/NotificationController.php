<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() 
    {
        $notifications = Notification::where('deleted_flag',false)->get();
        return view('admin.notification.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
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

        Notification::create($request->validated());

        return redirect()
            ->route('admin.notification.index')
            ->with('success', 'お知らせを登録しました。');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Notification $notification)
    {
         return view('admin.notification.show',compact('notification'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateNotificationRequest $request, $id)
    {
        $notification= Notification::findOrFail($id);

        $notification->title =$request->input('title');
        $notification->content =$request->input('content');
        $notification->start_date =$request->input('start_date');
        $notification->end_date =$request->input('end_date');
        $notification->save();

        return redirect()-> route('admin.notification.index')->with('success', '商品詳細を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification ->deleted_flag= true;
        $notification ->save();
        return redirect()->route('admin.notification.index')->with('success', '商品を削除しました。');
    }
}
