<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1>{{ $notification->title }}</h1>
        <div>
            <div>
                <p>{{ $notification->text }}</p>
            </div>
        </div>
        <a href="{{ route('laravel.showNotificationList') }}">お知らせ一覧へ戻る</a>
    </body>
</html>