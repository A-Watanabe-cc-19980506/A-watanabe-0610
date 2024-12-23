<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;">{{ $notification->title }}</h1>
        <div>
            <div>
                <p>{!! nl2br(e($notification->text)) !!}</p>
            </div>
        </div>
        <a href="{{ route('laravel.showNotificationList') }}">お知らせ一覧へ戻る</a>
    </body>
</html>