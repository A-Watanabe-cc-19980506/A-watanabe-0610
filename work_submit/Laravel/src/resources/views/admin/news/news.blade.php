<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notifications as $notification)
            <div>
                <p>{{ $notification->start_at }}&nbsp;&nbsp;
                    <a href="{{ route('content', ($notification->id)) }}">{{ Str::limit($notification->title, 7) }}</a>
                </p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('top') }}">トップへ戻る</a>
</body>

</html>