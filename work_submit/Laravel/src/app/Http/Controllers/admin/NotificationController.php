<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification; 

class NotificationController extends Controller
{
  public function create(){
    return view('admin.notification.create');
  }

    public function index(){
        $notifications = Notification::all(); 
        return view('admin.notification.index', compact('notifications')); 
        
}

public function store(Request $request)
{
    
    $request->validate([
        'title' => 'required|string|max:255',
        'text' => 'required|string|max:255', 
        'start_at' => 'required|date',
        'end_at' => 'required|date|after:start_at',
    ],[
        'title.required' => 'タイトルは必ず入力してください。',
        'title.max'=> 'タイトルは255文字以内で入力してください。',
        'text.required' => 'お知らせ内容は必ず入力してください。',
        'text.max'=> 'お知らせ内容は255文字以内で入力してください。',
        'start_at.required' => 'お知らせ開始日は必ず入力してください。',
        'start_at.date'=> 'お知らせ開始日は日付形式で入力してください。',
        'end_at.required' => 'お知らせ終了日は必ず入力してください。',
        'end_at.date'=> 'お知らせ終了日は日付形式で入力してください。',
        'end_at.after'=> 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    ]);

    Notification::create($request->except('_token'));

    return redirect()->route('admin.notification.index')->with('success', 'お知らせを登録しました');
}
public function show($id)
    {
        $notification = Notification::findOrFail($id); 
        return view('admin.notification.show', compact('notification'));
}
public function update(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'text' => 'required|string|max:255',
        'start_at' => 'required|date',
        'end_at' => 'required|date|after:start_at',
    ],[
        'title.required' => 'タイトルは必ず入力してください。',
        'title.max'=> 'タイトルは255文字以内で入力してください。',
        'text.required' => 'お知らせ内容は必ず入力してください。',
        'text.max'=> 'お知らせ内容は255文字以内で入力してください。',
        'start_at.required' => 'お知らせ開始日は必ず入力してください。',
        'start_at.date'=> 'お知らせ開始日は日付形式で入力してください。',
        'end_at.required' => 'お知らせ終了日は必ず入力してください。',
        'end_at.date'=> 'お知らせ終了日は日付形式で入力してください。',
        'end_at.after'=> 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    ]);

    $notification = Notification::findOrFail($request->id);
    $notification->update($request->all());

    // 更新
    return redirect()->route('admin.notification.index')->with('success', '更新しました');
}
public function destroy($id)
{

    $notification = Notification::findOrFail($id);
    $notification->delete();

    // 削除
    return redirect()->route('admin.notification.index');
}

}
