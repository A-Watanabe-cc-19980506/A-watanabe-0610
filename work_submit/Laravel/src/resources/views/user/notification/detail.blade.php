<html>
    <head>
        <title>お知らせ詳細</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body style="overflow-wrap: anywhere;">
        <h1>{{ $notifications['title'] }}</h1>
        <div>
            <p style="white-space: pre;">{{ $notifications['text'] }}</p>
        </div>
        <a href="{{ route('notification') }}">お知らせ一覧へ戻る</a>
    </body>
</html>