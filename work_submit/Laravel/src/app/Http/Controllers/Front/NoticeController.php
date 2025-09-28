<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Notice;

class NoticeController extends Controller
{
  public function index()
  {
    $notices = Notice::published()->orderByDesc('start_at')->orderByDesc('id')->paginate(10);
    return view('front.notices.index', compact('notices'));
  }

  public function show(Notice $notice)
  {
    if (!Notice::published()->whereKey($notice->id)->exists()) {
      abort(404);
    }
    return view('front.notices.show', compact('notice'));
  }
}
