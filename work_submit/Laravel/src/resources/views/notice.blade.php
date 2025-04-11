<html>
    <head>
        <title>お知らせ一覧</title>
    </head>
    <body>
        <h1>お知らせ一覧</h1>
        @foreach($notice as $notice)
        <div class="notice-item">
            <p>{{$notice->start->format('Y-m-d')}}
                <a href="{{route('notice.detail',$notice['id'])}}">{{Str::limit($notice->title, 20, '...') }}</a>
            </p>
        </div>
        @endforeach
        
        <a href="{{route('top')}}">トップへ戻る</a>
    </body>
</html>