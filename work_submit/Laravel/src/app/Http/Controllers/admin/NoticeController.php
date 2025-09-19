<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\NoticeRequest;
use App\Models\Notice;
class NoticeController extends Controller
{
  public function index()
  {
    $notices = Notice::orderByDesc('start_at')->orderByDesc('id')->paginate(10);
    return view('admin.notice.indexlist', compact('notices')); 
  }

  public function create()
  {
    return view('admin.notice.add');
  }

  public function store(NoticeRequest $request)
  {
    $v = $request->validated();
    $body = $v['body'] ?? $v['text'] ?? null; 
    Notice::create([
      'title' => $v['title'],
      'body' => $body,
      'start_at' => $v['start_at'],
      'end_at' => $v['end_at'],
    ]);
    return redirect()->route('admin.notices.index')->with('success', 'お知らせを登録しました。');
  }

  public function show(Notice $notice)
  {
    return redirect()->route('admin.notices.edit', $notice);
  }

  public function edit(Notice $notice)
  {
    return view('admin.notice.edit', compact('notice'));
  }

  public function update(NoticeRequest $request, Notice $notice)
  {
    $v = $request->validated();
    $body = $v['body'] ?? $v['text'] ?? null;
    $notice->update([
      'title' => $v['title'],
      'body' => $body,
      'start_at' => $v['start_at'],
      'end_at' => $v['end_at'],
    ]);
    return redirect()->route('admin.notices.index')->with('success', 'お知らせを更新しました。');
  }

  public function destroy(Notice $notice)
  {
    $notice->delete(); 
    return redirect()->route('admin.notices.index')->with('success', 'お知らせを削除しました。');
  }
}
