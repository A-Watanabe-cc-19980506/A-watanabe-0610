<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1>{{ $notification->title }}</h1>
        <p>{!! nl2br(e($notification->text)) !!}</p>
        <a href="{{ route('user.notification.list')}}">お知らせ一覧へ戻る</a>
    </body>
</html>