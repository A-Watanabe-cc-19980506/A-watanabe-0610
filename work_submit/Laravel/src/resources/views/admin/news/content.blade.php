<html>

<head>
    <title>お知らせ詳細</title>
</head>

<body>
    <h1 style="overflow-wrap: anywhere;">{{ $data['title'] }}</h1>
    <div>
        <p>{!!nl2br(e($data['text']))!!}</p>
    </div>
    <a href="{{ route('news') }}">お知らせ一覧へ戻る</a>
</body>

</html>