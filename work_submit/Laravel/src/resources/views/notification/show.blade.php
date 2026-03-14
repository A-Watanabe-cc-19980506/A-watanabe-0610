<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/notification/notification_show.css') }}">
</head>
<body>
    <div class="notification_container">
        <div class="notification_content">
            <h1>{{ $notifications->title }}</h1>
            <p>{!! nl2br(e($notifications->text)) !!}</p>
        </div>
    </div>
    <a href="{{ route('notifications.index') }}">お知らせ一覧へ戻る</a>
</body>
</html>