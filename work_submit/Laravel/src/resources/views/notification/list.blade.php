<html>

<head>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notifications as $notification)
            <div class="box">
                <p>{{ optional($notification->start_at)->format('Y/m/d') }}</p>
                <a class="compact" href="{{ route('notification.show', $notification->id) }}">
                    {{ $notification->title }}
                </a>
            </div>
            <br>
        @endforeach
    </div>
    <a href="{{ route('user.index') }}">トップへ戻る</a>

</body>

</html>