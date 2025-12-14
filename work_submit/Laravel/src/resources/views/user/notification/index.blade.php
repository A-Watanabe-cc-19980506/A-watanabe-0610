<html>
    <head>
        <title>お知らせ一覧</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        <div>
            @foreach($notifications as $notification)
                <div>
                    <p>
                        {{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}&nbsp;&nbsp;
                        <a href="{{ route('notifications.show', $notification->id) }}">
                            {{ \Illuminate\Support\Str::limit($notification->title, 30) }}
                        </a>
                    </p>
                </div>
            @endforeach
        </div>
        <a href="{{ route('top') }}">トップへ戻る</a>
    </body>
</html>