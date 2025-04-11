<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <div>
            <h1 style="overflow-wrap:anywhere;">{{$notice['title']}}</h1>
            <p>{!! nl2br($notice['content'])!!}</p>
        </div>
        <a href="{{route('notice')}}">お知らせ一覧に戻る</a>
    </body>
</html>