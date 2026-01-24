<!DOCTYPE html>
<html lang="ja">
<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet">
    <meta name="viewport">
    <link rel="stylesheet" href="{{ asset('css/home.notification.css') }}">
</head>
<body>
    <h1>お知らせ一覧</h1>
    @foreach ($notifications as $notification)
        <div class="notification_row">
            <span class="notification_date">
                {{ $notification->start_at->format('Y/m/d') }}
            </span>

            <a class="notification_title"
               href="{{ route('home.notifications.detail', $notification) }}">
                {{ $notification->title }}
            </a>
        </div>
    @endforeach

    <a href="{{ route('home.index') }}">トップへ戻る</a>  
</body>

