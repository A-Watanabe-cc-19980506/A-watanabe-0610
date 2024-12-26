<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @if (isset($notifications))
            <div>
                @foreach ($notifications as $notification)
                    <p>{{ $notification->trimStartAt }}&nbsp;&nbsp;
                        <a
                            href="{{ route('laravel.showNotificationDetail', $notification->id) }}">{{ Str::limit($notification->title, 20, '...') }}</a>
                    </p>
                @endforeach
            </div>
        @endif
    </div>
    <a href="{{ route('laravel.showIndex') }}">トップへ戻る</a>
</body>

</html>
