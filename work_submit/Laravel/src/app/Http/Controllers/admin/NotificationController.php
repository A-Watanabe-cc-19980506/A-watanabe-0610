<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Http\Requests\NotificationRequest;
use App\Models\Product;

class NotificationController extends Controller
{
  // お知らせ登録
  public function create(){
    return view('admin.notification.add');
  }

  public function store(NotificationRequest $request){
    $validated = $request->validated();
    // データベースに登録
    Notification::create($validated);
    return redirect()->route('admin.notification.index');
  }
  // データを一覧ページに渡す
  public function index(){
    $notifications = Notification::all();
    return view('admin.notification.notification', ['notifications' => $notifications]);
  }

  // 削除
  public function destroy($id){
    Notification::findOrFail($id)->delete();
    return response()->json(['success' => true]);
  }
  // 詳細表示
  public function edit($id){
    $notification = Notification::findOrFail($id);
    return view('admin.notification.detail', ['notification' => $notification]);
  }
  // 更新
  public function update(NotificationRequest $request, $id){
    $notification = Notification::findOrFail($id);
    $notification->update($request->validated());
    return redirect()->route('admin.notification.index');
  }
}

?>
