<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use Carbon\Carbon;

// ユーザー画面：お知らせ一覧
class NoticeController extends Controller
{
    public function index()
    {
        // 今日の日付を取得
        $today = Carbon::today();

        // 表示期間内のお知らせだけ取得
        $notices = Notice::where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->orderBy('start_date', 'desc')
            ->get();

        // 一覧画面に渡す
        return view('user.notice.index', compact('notices'));
    }

    // お知らせ詳細
    public function show($id)
    {
        // 今日の日付を取得
        $today = Carbon::today();

        // 指定されたID  表示期間内のお知らせを取得
        $notice = Notice::where('id', $id)
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->firstOrFail();

        // 詳細画面に渡す
        return view('user.notice.show', compact('notice'));
    }
}
