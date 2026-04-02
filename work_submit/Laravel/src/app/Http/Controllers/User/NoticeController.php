<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notice;
use Carbon\Carbon;

class NoticeController extends Controller {
  public function index() {
    $today = Carbon::today();
    $notices = Notice::where('start_at', '<=', $today)
    ->where('end_at', '>=', $today)
    ->orderBy('start_at', 'desc')
    ->get();

    return view('notices.index', compact('notices'));
  }

  public function show($notice) {
    $notice = Notice::findOrFail($notice);

    return view('notices.show', compact('notice'));
  }
}