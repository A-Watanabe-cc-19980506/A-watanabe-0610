<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h1>{{ $notification->title }}</h1>
    <div>
        <p>{!!  nl2br(e($notification->text)) !!}</p>
    </div>
    <a href="{{ route('user.notifications.index') }}">お知らせ一覧へ戻る</a>
</body>

</html>
