<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $notification->title }}</title>
    <link rel="stylesheet" href="{{ asset('notificationdetail.css') }}">
</head>
<body>

    <h1 class="notice_title">{{ $notification->title }}</h1>

    @if(!empty($notification->text))
        <div class="notice_content">
            {!! nl2br(e($notification->text)) !!}
        </div>
    @endif

    <a href="{{ route('notifications.list') }}" class="back_link">お知らせ一覧へ戻る</a>
</body>
</html>
