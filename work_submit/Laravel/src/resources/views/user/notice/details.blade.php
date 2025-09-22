<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/user/top_notice.css') }}">
</head>

<body>
    <h1 class="line">{{ $notifications->title }}</h1>
    <div>
        <p class="line">{{ $notifications->text }}</p>
    </div>
    <a href="{{ route('list') }}">お知らせ一覧へ戻る</a>
</body>

</html>