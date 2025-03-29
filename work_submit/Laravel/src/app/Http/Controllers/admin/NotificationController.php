<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistNotificationRequest;
use App\Http\Requests\UpdateNotificationRequest;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    //お知らせ一覧
    public function index()
    {
        // $users = Product::all();
        // dd($users);
        return view('admin.notification.index');
    }

    //お知らせ登録画面
    public function add()
    {
        // $categories = Category::all()->toArray();
        // return view('admin.product.add', compact('categories'));
        return view('admin.notification.add');
    }

    //お知らせ登録
    public function register(RegistNotificationRequest $request)
    {
        //お知らせ内容をテーブルに登録
        $notification = new Notification();
        $notification->title = $request->title;
        $notification->text = $request->text;
        $notification->start_at = $request->start_at;
        $notification->end_at = $request->end_at;
        $notification->save();
        // return view('admin.notification.index');
        return redirect('/admin/notification');
    }

    //お知らせ削除
    public function delete(string $id)
    {
        $notification = Notification::find($id);
        $notification->delete();
        //再読み込み（リダイレクトとかのほうがいいかも）
        // return view('admin.notification.index');
        return redirect('/admin/notification');
    }

    // 商品詳細画面
    public function detail(Notification $notification)
    {
        //対象IDのクラスを引き渡しする
        return view('admin.notification.detail', ['notification' => $notification]);
    }

    // お知らせ詳細更新機能
    public function update(UpdateNotificationRequest $request)
    {
        //お知らせ内容をテーブルにて更新
        $notification = Notification::find($request->id);
        $notification->title = $request->title;
        $notification->text = $request->text;
        $notification->start_at = $request->start_at;
        $notification->end_at = $request->end_at;
        $notification->save();
        return view('admin.notification.index');
    }
}
