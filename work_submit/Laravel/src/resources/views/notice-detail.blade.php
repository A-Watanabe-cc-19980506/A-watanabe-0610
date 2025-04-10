<html>
    <head>
        <title>お知らせ詳細</title>
    </head>
    <body>
        <div>
            <h1>{{$notice['title']}}</h1>
            <p>{{$notice['content']}}</p>
        </div>
        <a href="{{route('notice')}}">お知らせ一覧に戻る</a>
    </body>
</html>