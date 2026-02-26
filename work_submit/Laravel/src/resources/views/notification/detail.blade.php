<html>

<head>
    <link rel="stylesheet" href="{{ asset('css/notification.css') }}">
    <title>お知らせ詳細</title>
</head>

<body>
    <h1 style="overflow-wrap:anywhere;">{{ $notification->title }}</h1>
    <div>
        <p class="enter">{{ $notification->text }}</p>
    </div>
    <a href="{{ route('notification.index') }}">お知らせ一覧へ戻る</a>

</body>

</html>