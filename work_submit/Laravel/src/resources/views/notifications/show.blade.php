<html>

<head>
    <title>{{ $notification->title }}</title>
</head>

<body>
    <h1>{{ $notification->title }}</h1>

    <div>
        {!! nl2br(e($notification->text)) !!}
    </div>
    <a href="{{ route('notifications.index') }}">お知らせ一覧へ戻る</a>
</body>

</html>
