<html lang="ja">
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/user/notification_detail.css') }}">
    </head>
    <body>
        <h1>{{ $notification->title }}</h1>
        <div>
            <p>{!! nl2br($notification->text) !!}</p>
        </div>
        <a href="{{ route('user.notification.list') }}">お知らせ一覧へ戻る</a>
    </body>
</html>
