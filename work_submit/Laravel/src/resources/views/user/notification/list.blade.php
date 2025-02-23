<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        <div>
            @foreach ($notifications as $notification)
            @if (Carbon\Carbon::now()->between(Carbon\Carbon::parse($notification->start_at), Carbon\Carbon::parse($notification->end_at)))
            <div>
                <p>
                    {{ Carbon\Carbon::parse($notification->created_at)->format('Y/m/d') }}
                    <a href="{{ route('notification.detail', $notification->id) }}">
                        {{ $notification->title }}
                    </a>
                </p>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    <a href="{{ route('top') }}">トップへ戻る</a>
</body>

</html>