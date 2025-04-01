<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="notification">
        <tr>
            <th>お知らせid</th>
            <th>タイトル</th>
            <th>開始日</th>
            <th>終了日</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>
        @foreach($notifications as $row => $value)
        <tr>
            <td>{{$value['id']}}</td>
            <td>{{$value['title']}}</td>
            <td>{{$value['start_at']->format('Y/m/d')}}</td>
            <td>{{$value['end_at']->format('Y/m/d')}}</td>
            <td><a href="{{ route ('admin.notification.detail',['id'=> $value['id'] ] ) }}">詳細</a></td>
            <td>
                <a href="{{ route ('admin.notification.destroy',['id'=> $value['id'] ] ) }}" onclick="return confirm('削除しますか?')">削除</a>
            </td>
        </tr>
        @endforeach
    </table>

    <div class>
        <a href="{{ route('admin.index') }}">戻る</a>
    </div>
</body>

</html>