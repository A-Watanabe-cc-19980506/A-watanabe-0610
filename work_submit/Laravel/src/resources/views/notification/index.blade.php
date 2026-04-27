<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <div>
            <div>
                @foreach($notifications as $notification)
                <p>{{ $notification->start_at }}&nbsp;&nbsp;
                    <a href="{{ route('notifications.show', $notification->id) }}">
                        {{ $notification->title }}</a>
                </p>
                @endforeach
            </div>
        </div>
        <a href="{{ route('home') }}">トップへ戻る</a>
    </body>
</html>