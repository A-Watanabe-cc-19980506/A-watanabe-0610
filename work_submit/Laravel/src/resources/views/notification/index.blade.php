<html>

<head>
    <title>お知らせ一覧</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <!-- お知らせ一覧 -->
    <div class="notification_area">
        <h2>お知らせ一覧</h2>

        @foreach ($notifications as $notification)
        <div class="notification_item">
            <span class="notification_date">{{ $notification->start_date }}</span>
            <a href="{{ route('notification.show', $notification->id) }}">
                {{ Str::limit($notification->title, 20, '…') }}
            </a>
        </div>
        @endforeach

        <a href="{{ route('top') }}">トップへ戻る</a>
    </div>

</body>

</html>