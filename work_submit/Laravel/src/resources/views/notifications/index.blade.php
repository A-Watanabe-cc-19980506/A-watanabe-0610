<html>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
<head>
    <title>お知らせ一覧</title>
</head>
<body>
    <h1>お知らせ一覧</h1>
    <div>
        @if ($notifications->isEmpty())
            <p>お知らせはまだありません。</p>
        @else
            @foreach ($notifications as $notification)
                <div class="notification-row">
                    <span class="notification-date">
                        {{ $notification->created_at->format('Y/m/d') }}
                    </span>
                    <span class="notification-title">
                        <a href="{{ route('notifications.show', $notification->id) }}">
                            {{ $notification->title }}
                        </a>
                    </span>
                </div>
            @endforeach
        @endif
    </div>
    <a href="{{ route('home') }}">トップへ戻る</a>
</body>
</html>
