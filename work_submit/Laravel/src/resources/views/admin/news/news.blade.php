<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($data as $val)
            <div>
                <p>{{ $val->start_at }}&nbsp;&nbsp;
                    <a href="{{ route('content', ($val->id)) }}">{{ $val->title }}</a>
                </p>
            </div>
        @endforeach
    </div>
    <a href="{{ route('top') }}">トップへ戻る</a>
</body>

</html>