<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/notification/notification_index.css') }}">
</head>
<body>
    <div class="notification_container">
        <h1>お知らせ一覧</h1>
        <ul>
            @foreach($notifications as $notification)
                <li>
                    <span>{{ $notification->created_at->format('Y/m/d') }}</span>
                    <a href="{{ route('notifications.show', $notification->id) }}">{{ $notification->title }}</a>
                </li>
            @endforeach
        </ul>
        <a href="{{ route('main') }}">トップへ戻る</a>
    </div>
</body>
</html>