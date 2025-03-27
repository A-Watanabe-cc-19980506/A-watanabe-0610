<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach($notifications as $row => $value)
        <div>
            <p>{{$value['start_at']->format('Y/m/d')}}
                <a href="{{ route ('user.notification.detail',['id'=> $value['id'] ] ) }}">{{$value['title']}}</a>
            </p>
        </div>
        @endforeach
    </div>
    <a href="{{ route('user.top') }}">トップへ戻る</a>
</body>

</html>