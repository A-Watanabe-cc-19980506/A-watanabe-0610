<html>
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    </head>
    <body>
        <h1 class="notification-title">{{ $notification->title }}</h1>
        <p class="notification-text">{!! nl2br(e($notification->text)) !!}</p>
        <a href="{{ route('user.notification.list')}}">お知らせ一覧へ戻る</a>
    </body>
</html>