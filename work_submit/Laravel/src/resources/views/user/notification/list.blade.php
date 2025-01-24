<html>
    <head>
        <title>お知らせ一覧</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        @foreach($notifications as $notification)
        <div>
            <div>
                <p>{{ $notification['created_at']->format('Y/m/d') }}
                    <a href="{{ route('notification.detail', $notification['id']) }}">{{ $notification['title'] }}</a>
                </p>
            </div>
        @endforeach
        </div>
        <a href="{{ route('top') }}">トップへ戻る</a>
    </body>
</html>