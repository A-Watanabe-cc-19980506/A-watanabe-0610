<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notifications as $notification)
            <div>
                <p>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}&nbsp;&nbsp;<a href="{{ Route('Notification.details', $notification->id) }}">{{ Str::limit($notification->title, 20, '...') }}</a>
            </div>
        @endforeach
    </div>
    <a href="{{ route('index')}}">トップへ戻る</a>
</body>

</html>