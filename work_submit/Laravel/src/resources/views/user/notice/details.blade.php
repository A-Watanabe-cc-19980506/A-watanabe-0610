<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <h1 style="overflow-wrap:anywhere;">{{ $notifications->title }}</h1>
        <div>
            <p>{{ $notifications->text }}</p>
        </div>
        <a href="{{ route('list') }}">お知らせ一覧へ戻る</a>
    </body>
</html>