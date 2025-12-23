<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('notificationshow.css') }}">
</head>
<body>
<h1 class="notice_title">お知らせ一覧</h1>
<div class="notice_list">
    @forelse ($notifications as $notification)
        <p class="notice_item">
            {{-- 日付 --}}
            {{ $notification->start_at->format('Y/m/d') }}
            &nbsp;
            {{-- メンテナンスのお知らせタイトル --}}
            <a href="{{ route('notifications.detail', $notification->id) }}" class="notice_link"> {{\Illuminate\Support\Str::limit( $notification->title, 20) }}</a>
        </p>
    @empty
        <p>お知らせはありません。</p>
    @endforelse
  <p class="back_area">
    <a href="{{ url('/') }}" class="back_link">トップへ戻る</a>
　</p>
</div>
</body>
</html>