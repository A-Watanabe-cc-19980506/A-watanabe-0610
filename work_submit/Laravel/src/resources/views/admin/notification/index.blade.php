<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <table class="product_table">
        <thead>
            <tr>
                <th>お知らせid</th>
                <th>タイトル</th>
                <th>開始日</th>
                <th>終了日</th>
                <th>詳細</th>
                <th>削除</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notifications as $notification)
            <tr>
                <td>{{ $notification->id}}</td>
                <td class="title">{{ $notification->title}}</td>
                <td>{{ $notification->start_date}}</td>
                <td>{{ $notification->end_date}}</td>
                <td>
                    <a href="{{route('admin.notification.show', $notification->id)}}">詳細</a>
                </td>
                <td>
                    <form action="{{route('admin.notification.destroy', $notification->id)}}" method="post" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <a href="#" onclick="event.preventDefault(); if(confirm('削除しますか？')){ this.closest('form').submit(); }">削除</a>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
     <a href="/admin">戻る</a>
</body>
</html>