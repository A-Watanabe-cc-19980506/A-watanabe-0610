<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Requests\UpdateNewsRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $notifications = Notification::all();
        return view('admin.notifications.all', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        $notifications = Notification::all();
        return view('admin.notifications.add', compact('notifications'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreNotificationRequest $request){
        try{
            $validatedData = $request->validated();
            Notification::create($validatedData);
            return redirect()->route('admin.notifications.index')
            ->with('success_message', 'お知らせを登録しました。');
        }catch (\Exception $e) {
            return redirect()->route('admin.notifications.index')
            ->with('error_message', 'お知らせの登録に失敗しました');
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id){
        try {
            $notification = Notification::findOrFail($id);
            return view('admin.notifications.edit', compact('notification'));
        } catch (\Exception $e) {
            return redirect()->route('admin.notifications.index')
            ->with('error_message', 'お知らせが見つかりません。');
        }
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
        try {
            $notification = Notification::findOrFail($id);
            $validatedData = $request->validated();
            $notification->update($validatedData);
            return redirect()->route('admin.notifications.index')
            ->with('success_message', 'お知らせを更新しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.notifications.index')
            ->with('error_message', 'お知らせが見つかりません。');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $notification = Notification::findOrFail($id);
            $notification->delete();
            return redirect()->route('admin.notifications.index')
            ->with('success_message', 'お知らせを削除しました。');
        } catch (\Exception $e) {
            return redirect()->route('admin.notifications.index')
            ->with('error_message', 'お知らせが見つかりません。');
        }
    }
}
