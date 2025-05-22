<html>

<head>
    <title>お知らせ詳細</title>
</head>

<body>
    <h1 style="overflow-wrap: anywhere;">{{ $notifications['title'] }}</h1>
    <div>
        <p>{!!nl2br(e($notifications['text']))!!}</p>
    </div>
    <a href="{{ route('news') }}">お知らせ一覧へ戻る</a>
</body>

</html>