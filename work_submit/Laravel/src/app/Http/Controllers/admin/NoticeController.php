<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Http\Requests\RegistNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;

class NoticeController extends Controller
{
    //一覧
    public function list()
    {
        $notice = Notice::all();
        return view('admin.notice.list',compact('notice'));
    }
    
    //登録画面
    public function add()
    {
        return view('admin.notice.add');
    }

    //登録処理
    public function store(RegistNoticeRequest $request)
    {
        $notice = new Notice;
        $notice-> title= $request->title;
        $notice-> content= $request-> content;
        $notice-> start= $request-> start;
        $notice-> end= $request-> end;
        $notice->save();
        return redirect()->route('admin.notice.list');
    }
    //詳細画面
    public function detail($id)
    {
        $notice = Notice::find($id);
        return view('admin.notice.detail', compact('notice'));
    }
    //更新
    public function update(UpdateNoticeRequest $request,$id)
    {
        $notice = Notice::find($id);
        $notice-> title= $request->title;
        $notice-> content= $request-> content;
        $notice-> start= $request-> start;
        $notice-> end= $request-> end;
        $notice->save();
        return redirect()->route('admin.notice.list');
    }
    //削除
    public function destroy($id)
    {
        $notice=Notice::find($id);
        $notice->delete();
        return redirect()->route('admin.notice.list');
    }

}
