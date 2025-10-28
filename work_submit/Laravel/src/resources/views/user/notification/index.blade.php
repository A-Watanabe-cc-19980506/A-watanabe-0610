<html>

<head>
    <title>お知らせ一覧</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    @php
        $notificationTitleLimit = 40; // お知らせタイトルの最大表示文字数
    @endphp
    
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notifications as $notification)
            <div>
                <p>{{ $notification->start_at->format('Y/m/d') }}&nbsp;&nbsp;
                    <a href="{{ route('user.notifications.show', $notification->id) }}">
                        {{ \Illuminate\Support\Str::limit($notification->title, $notificationTitleLimit, '...') }}
                    </a>
                </p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('user.index') }}">トップへ戻る</a>
</body>

</html>
