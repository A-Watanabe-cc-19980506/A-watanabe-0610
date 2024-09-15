<html lang="ja">
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/user/notification_detail.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body class="vsc-initialized" cz-shortcut-listen="true">
        <h1>{{ $notification->title }}</h1>
        <div class="">
            <p>{!! nl2br($notification->text) !!}</p>
        </div>
        <a href="{{ route('user.notification.list') }}">お知らせ一覧へ戻る</a>
    </body>
</html>
