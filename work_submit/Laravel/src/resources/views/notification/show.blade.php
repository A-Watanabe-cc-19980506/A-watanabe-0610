<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;">{!! nl2br(e($notification->title)) !!}</h1>
        <div>
            <p>{!! nl2br(e($notification->text)) !!}</p>
        </div>
        <a href="{{ route('notifications.list') }}">お知らせ一覧へ戻る</a>
    </body>
</html>