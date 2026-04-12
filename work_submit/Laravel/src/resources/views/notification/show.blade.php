<html>

<head>
    <title>お知らせ詳細</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <!-- お知らせ詳細 -->
    <div class="notification_area">
        <h2>{{ $notification->title }}</h2>
        <p class="notification_date">{{ $notification->start_date }}</p>
        <div class="notification_body">
            {{ $notification->body }}
        </div>

        <a href="{{ route('notification.index') }}">お知らせ一覧へ戻る</a>
    </div>

</body>

</html>